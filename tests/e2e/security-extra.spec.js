const {test,expect}=require('@playwright/test');
const {db,token,session,users}=require('./helpers');
const fs=require('fs');
const path=require('path');
const crypto=require('crypto');
const {execFileSync}=require('child_process');
const root=path.join(__dirname,'../..');
const storage=()=>execFileSync('php',['-r',"require 'config.php'; echo storage_path();"],{cwd:root,encoding:'utf8'}).trim();
const uid=()=>crypto.randomBytes(6).toString('hex');
function tempUser(role='Пользователь',flag=null){
 const username='qa_sec_'+uid();
 const q=db('INSERT INTO users (username,password,role,is_active,access_tenders,access_customers,access_executors,access_contracts,access_bank_guarantees,access_commercial_offers) SELECT ?,password,?,1,?,?,?,?,?,? FROM users WHERE username=?',[username,role,...['tenders','customers','executors','contracts','bank_guarantees','commercial_offers'].map(x=>x===flag?1:0),'qa_admin']);
 if(flag)db(`UPDATE users SET access_${flag}_write=1,access_${flag}_delete=1 WHERE id=?`,[Number(q.lastId)]);
 return {id:Number(q.lastId),username,password:users().qa_admin.password};
}
async function loginAs(playwright,account){
 const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107'});
 const first=await api.get('/login.php');
 const r=await api.post('/login.php',{form:{login:account.username,password:account.password,csrf_token:token(await first.text())},maxRedirects:0});
 expect(r.status()).toBe(303);
 const home=await api.get('/index.php');
 expect(home.status()).toBe(200);
 return {api,csrf:token(await home.text())};
}

test('private documents require section permission and an authoritative DB attachment',async({playwright,request})=>{
 const idTag=uid();const relative='contracts/dogovora/security_'+idTag+'.txt';
 const orphan='contracts/dogovora/unattached_'+idTag+'.txt';
 const base=storage();fs.mkdirSync(path.dirname(path.join(base,relative)),{recursive:true});
 fs.writeFileSync(path.join(base,relative),'synthetic private document');fs.writeFileSync(path.join(base,orphan),'synthetic unattached document');
 const num=String(Date.now());
 const customer=Number(db('INSERT INTO customers (polnoe_naimenovanie,inn,ogrn,yuridicheskiy_adres,fio_rukovoditelya,dolzhnost,telefon,email) VALUES (?,?,?,?,?,?,?,?)',['QA Security Customer',num.slice(-10),num,'QA Address','QA Contact','QA Director','+70000000000','security@example.test']).lastId);
 const contract=Number(db("INSERT INTO contracts (predmet_dogovora,nomer_dogovora,data_nachala,data_okonchaniya,avtoprodlenie_dogovora,stoimost_dogovora,dokumenty,customer_id) VALUES (?,?,'2026-01-01','2026-12-31','НЕТ',1,?,?)",['QA Security Contract',idTag,JSON.stringify([relative]),customer]).lastId);
 const limited=tempUser('Пользователь','customers');let admin,reader;
 try{
  admin=await session(playwright);reader=await loginAs(playwright,limited);
  const url='/download.php?file='+encodeURIComponent(relative);
  expect((await request.get(url,{maxRedirects:0})).status()).toBe(303);
  expect((await reader.api.get(url,{maxRedirects:0})).status()).toBe(403);
  const good=await admin.api.get(url);expect(good.status()).toBe(200);expect(await good.text()).toBe('synthetic private document');expect(good.headers()['content-disposition']).toContain('attachment');
  expect((await admin.api.get('/download.php?file='+encodeURIComponent(orphan))).status()).toBe(404);
  for(const bad of ['../.env','contracts/dogovora/../../.env','contracts/dogovora/%2e%2e%2f.env','https://evil.example.test/a.txt','backups/secret.sql','contracts/dogovora/x\0.pdf'])expect((await admin.api.get('/download.php?file='+encodeURIComponent(bad))).status()).toBe(400);
  expect((await admin.api.get('/contracts/dogovora/'+path.basename(relative))).status()).toBe(404);
 }finally{
  db('DELETE FROM contracts WHERE id=?',[contract]);db('DELETE FROM customers WHERE id=?',[customer]);db('DELETE FROM users WHERE id=?',[limited.id]);
  for(const f of [relative,orphan])fs.rmSync(path.join(base,f),{force:true});if(admin)await admin.api.dispose();if(reader)await reader.api.dispose();
 }
});

test('administrator password reset immediately invalidates an existing session',async({playwright})=>{
 const account=tempUser();let admin,target,newLogin;
 try{
  target=await loginAs(playwright,account);admin=await session(playwright);
  const password=crypto.randomBytes(20).toString('hex');
  const r=await admin.api.post('/users/edit.php?id='+account.id,{form:{csrf_token:admin.csrf,_revision:db('SELECT revision FROM users WHERE id=?',[account.id]).rows[0].revision,username:account.username,password,password_confirm:password,role:'Пользователь'},maxRedirects:0});
  expect([302,303]).toContain(r.status());
  expect((await target.api.get('/index.php',{maxRedirects:0})).status()).toBe(303);
  newLogin=await loginAs(playwright,{...account,password});
  expect((await newLogin.api.get('/index.php')).status()).toBe(200);
 }finally{db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[account.id]);db('DELETE FROM users WHERE id=?',[account.id]);for(const item of [admin,target,newLogin])if(item)await item.api.dispose();}
});

test('login rehash and account rename change users only while legacy employee credentials stay immutable',async({playwright})=>{
 const name='qa_link_'+uid();const password=crypto.randomBytes(16).toString('hex');
 const hash=execFileSync('php',['-r',"echo password_hash(stream_get_contents(STDIN), PASSWORD_BCRYPT, ['cost'=>4]);"],{input:password,encoding:'utf8'});
 const employee=Number(db("INSERT INTO executors (login_ispolnitelya,parol_ispolnitelya,fio_ispolnitelya,dolzhnost_ispolnitelya,telefon,email,status) VALUES (?,?,?,?,?,?,'Работает')",[name,hash,'QA Linked Employee','QA Position','+70000000000',name+'@example.test']).lastId);
 const user=Number(db("INSERT INTO users (username,password,role,executor_id,is_active) VALUES (?,?,'Пользователь',?,1)",[name,hash,employee]).lastId);
 let logged,admin;
 try{
  logged=await loginAs(playwright,{username:name,password});
  const row=db('SELECT u.password up,e.parol_ispolnitelya ep FROM users u JOIN executors e ON e.id=u.executor_id WHERE u.id=?',[user]).rows[0];
  expect(row.ep).toBe(hash);expect(row.up).not.toBe(hash);
  admin=await session(playwright);const renamed='qa_ren_'+uid();
  const r=await admin.api.post('/users/edit.php?id='+user,{form:{csrf_token:admin.csrf,_revision:db('SELECT revision FROM users WHERE id=?',[user]).rows[0].revision,executor_id:String(employee),username:renamed,password:'',password_confirm:'',role:'Пользователь'},maxRedirects:0});expect([302,303]).toContain(r.status());
  const identity=db('SELECT u.username un,e.login_ispolnitelya en FROM users u JOIN executors e ON e.id=u.executor_id WHERE u.id=?',[user]).rows[0];expect(identity.un).toBe(renamed);expect(identity.en).toBe(name);expect(db('SELECT parol_ispolnitelya FROM executors WHERE id=?',[employee]).rows[0].parol_ispolnitelya).toBe(hash);
  await logged.api.dispose();logged=await loginAs(playwright,{username:renamed,password});expect((await logged.api.get('/index.php')).status()).toBe(200);
 }finally{db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[user]);db('DELETE FROM users WHERE id=?',[user]);db('DELETE FROM executors WHERE id=?',[employee]);for(const item of [logged,admin])if(item)await item.api.dispose();}
});

test('rate limiting persists across new browser cookie jars',async({playwright})=>{
 const base=storage(),folder=path.join(base,'rate-limit'),login='qa_rate_'+uid();
 const hashes=['ip:127.0.0.1','user:'+login].map(x=>crypto.createHash('sha256').update(x).digest('hex')+'.json');
 fs.mkdirSync(folder,{recursive:true});
 const before=hashes.map(f=>fs.existsSync(path.join(folder,f))?fs.readFileSync(path.join(folder,f)):null);
 // Isolated QA only; preserve the shared local IP limiter exactly after the scenario.
 for(const f of hashes)fs.rmSync(path.join(folder,f),{force:true});
 try{
  for(let i=0;i<11;i++){
   const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107'});
   try{
    const first=await api.get('/login.php');const r=await api.post('/login.php',{form:{login,password:'wrong synthetic password',csrf_token:token(await first.text())},maxRedirects:0});
    expect(r.status()).toBe(i===10?429:200);
   }finally{await api.dispose();}
  }
 }finally{hashes.forEach((f,i)=>{const target=path.join(folder,f);if(before[i]===null)fs.rmSync(target,{force:true});else fs.writeFileSync(target,before[i]);});}
});

test('valid credentials for an unavailable linked profile get a generic authentication rejection, never a service failure',async({playwright})=>{
 const name='qa_reject_'+uid();const hash=db('SELECT password FROM users WHERE username=?',['qa_admin']).rows[0].password;
 const employee=Number(db("INSERT INTO executors (fio_ispolnitelya,dolzhnost_ispolnitelya,telefon,email,status) VALUES (?,?,?,?,'Работает')",['QA unavailable profile','QA Position','+70000000000',name+'@example.test']).lastId);
 const account=Number(db("INSERT INTO users (username,password,role,executor_id,is_active) VALUES (?,?,'Пользователь',?,1)",[name,hash,employee]).lastId);
 try{
  for(const [state,archived,status] of [['draft',null,'Работает'],['active','2026-01-01 00:00:00','Работает'],['active',null,'Не работает']]){
   db('UPDATE executors SET record_state=?,archived_at=?,status=? WHERE id=?',[state,archived,status,employee]);
   const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107'});
   try{const first=await api.get('/login.php');const response=await api.post('/login.php',{form:{login:name,password:users().qa_admin.password,csrf_token:token(await first.text())},maxRedirects:0});expect(response.status()).toBe(200);const html=await response.text();expect(html).toContain('Неверный логин или пароль');expect(html).not.toMatch(/Employee|Account changed|Вход временно недоступен/);expect((await api.get('/index.php',{maxRedirects:0})).status()).toBe(303);}
   finally{await api.dispose();}
  }
 }finally{db('DELETE FROM users WHERE id=?',[account]);db('DELETE FROM executors WHERE id=?',[employee]);const file=path.join(storage(),'rate-limit',crypto.createHash('sha256').update('user:'+name).digest('hex')+'.json');fs.rmSync(file,{force:true});}
});

test('employee section permission cannot reset a linked administrator account',async({playwright})=>{
 const name='qa_priv_'+uid();const originalHash=db('SELECT password FROM users WHERE username=?',['qa_admin']).rows[0].password;
 const data={_revision:'1',login_ispolnitelya:name,parol_ispolnitelya:'',fio_ispolnitelya:'QA Privileged Employee',dolzhnost_ispolnitelya:'QA Position',telefon:'+70000000000',email:name+'@example.test',status:'Работает',primechanie:''};
 const employee=Number(db('INSERT INTO executors (login_ispolnitelya,parol_ispolnitelya,fio_ispolnitelya,dolzhnost_ispolnitelya,telefon,email,status) VALUES (?,?,?,?,?,?,?)',[name,originalHash,data.fio_ispolnitelya,data.dolzhnost_ispolnitelya,data.telefon,data.email,data.status]).lastId);
 const privileged=Number(db("INSERT INTO users (username,password,role,executor_id,is_active) VALUES (?,?,'Администратор',?,1)",[name,originalHash,employee]).lastId);
 const limited=tempUser('Пользователь','executors');let logged;
 try{
  logged=await loginAs(playwright,limited);
  for(const delta of [{parol_ispolnitelya:'Changed-test-password!'},{login_ispolnitelya:'qa_evil_'+uid()},{status:'Не работает'}]){
   const r=await logged.api.post('/executors/edit.php?id='+employee,{form:{...data,...delta,csrf_token:logged.csrf},maxRedirects:0});expect(r.status()).toBe(422);
   expect(db('SELECT username,password,role,is_active FROM users WHERE id=?',[privileged]).rows[0]).toMatchObject({username:name,password:originalHash,role:'Администратор',is_active:1});
  }
  const safe=await logged.api.post('/executors/edit.php?id='+employee,{form:{...data,fio_ispolnitelya:'QA Updated Contact',csrf_token:logged.csrf},maxRedirects:0});expect(safe.status()).toBe(303);
  expect(db('SELECT fio_ispolnitelya FROM executors WHERE id=?',[employee]).rows[0].fio_ispolnitelya).toBe('QA Updated Contact');
 }finally{db("DELETE FROM audit_events WHERE (section='users' AND record_id IN (?,?)) OR (section='executors' AND record_id=?)",[limited.id,privileged,employee]);db('DELETE FROM users WHERE id IN (?,?)',[limited.id,privileged]);db('DELETE FROM executors WHERE id=?',[employee]);if(logged)await logged.api.dispose();}
});

test('simultaneous demotions cannot remove the last active administrator',async({playwright})=>{
 const admins=db("SELECT id,username,role,is_active,revision FROM users WHERE role='Администратор' AND is_active=1 AND is_read_only=0").rows;
 test.skip(admins.length!==1||admins[0].username!=='qa_admin','Requires a sole seeded QA administrator');
 const account=admins[0];let a,b;
 try{
  a=await session(playwright);b=await session(playwright);
  const send=({api,csrf})=>api.post('/users/edit.php?id='+account.id,{form:{csrf_token:csrf,_revision:db('SELECT revision FROM users WHERE id=?',[account.id]).rows[0].revision,username:account.username,password:'',password_confirm:'',role:'Пользователь'},maxRedirects:0});
  const results=await Promise.all([send(a),send(b)]);
  for(const r of results){expect(r.status()).toBe(422);expect(await r.text()).toContain('последнего активного администратора');}
  expect(db('SELECT role,is_active FROM users WHERE id=?',[account.id]).rows[0]).toMatchObject({role:'Администратор',is_active:1});
 }finally{
  db('UPDATE users SET role=?,is_active=? WHERE id=?',[account.role,account.is_active,account.id]);
  for(const item of [a,b])if(item)await item.api.dispose();
 }
});
