const {test,expect}=require('@playwright/test');
const {session,db}=require('./helpers');
const {payload,create}=require('./fixtures');
const fs=require('fs');
const path=require('path');
const crypto=require('crypto');
const {execFileSync}=require('child_process');
const {spawn}=require('child_process');
const root=path.join(__dirname,'../..');
const id=()=>crypto.randomBytes(6).toString('hex');
const storage=()=>process.env.TENDERCRM_STORAGE_DIR||execFileSync('php',['-r',"require 'config.php'; echo storage_path();"],{cwd:root,encoding:'utf8'}).trim();

function privateFile(label,old=true){
 const relative='contracts/dogovora/maintenance_'+id()+'_'+label+'.txt';
 const absolute=path.join(storage(),relative);
 fs.mkdirSync(path.dirname(absolute),{recursive:true});fs.writeFileSync(absolute,'Synthetic TenderCRM maintenance regression.',{mode:0o600});
 const age=new Date(Date.now()-(old?7200000:0));fs.utimesSync(absolute,age,age);
 return {relative,absolute};
}
async function scan(api){const r=await api.get('/settings/check_orphaned_files.php');expect(r.status()).toBe(200);const data=await r.json();expect(data.success).toBe(true);return data.orphanedFiles;}
const clean=(api,csrf,files)=>api.post('/settings/clean_orphaned_files.php',{data:{files},headers:{'X-CSRF-Token':csrf},maxRedirects:0});
async function ownedContract(api,csrf,documents=[]){
 const customer=await create(api,csrf,'customers',payload('customers'));
 try{const contract=await create(api,csrf,'contracts',payload('contracts',{customer:customer.id}));db('UPDATE contracts SET dokumenty=? WHERE id=?',[JSON.stringify(documents),contract.id]);return {customer:customer.id,contract:contract.id};}
 catch(e){db('DELETE FROM contracts WHERE customer_id=?',[customer.id]);db('DELETE FROM customers WHERE id=?',[customer.id]);throw e;}
}
function removeContract(ref){if(!ref)return;db("DELETE FROM audit_events WHERE (section='contracts' AND record_id=?) OR (section='customers' AND record_id=?)",[ref.contract,ref.customer]);db('DELETE FROM contracts WHERE id=?',[ref.contract]);db('DELETE FROM customers WHERE id=?',[ref.customer]);}
function removeFiles(files){for(const file of files)fs.rmSync(file.absolute,{force:true});}

test('full-backup exclusive mutex pauses mutations without blocking reads or login',async({playwright})=>{
 const admin=await session(playwright);const values=payload('customers');let created,secondary,holder;
 let released;
 try{
  const script="require 'config.php'; $fp=fopen(storage_path('.operations.lock'),'c'); if(!$fp||!flock($fp,LOCK_EX))exit(2); echo \"LOCKED\\n\"; fflush(STDOUT); fgets(STDIN); flock($fp,LOCK_UN); fclose($fp);";
  holder=spawn('php',['-r',script],{cwd:root,stdio:['pipe','pipe','pipe']});
  released=new Promise((resolve,reject)=>{holder.once('close',resolve);holder.once('error',reject);});
  await new Promise((resolve,reject)=>{
   let text='';const timeout=setTimeout(()=>reject(Error('Mutex holder did not become ready')),15000);
   holder.stdout.on('data',chunk=>{text+=chunk.toString();if(text.includes('LOCKED')){clearTimeout(timeout);resolve();}});
   holder.once('error',()=>{clearTimeout(timeout);reject(Error('Mutex holder failed'));});
   holder.once('close',()=>{clearTimeout(timeout);if(!text.includes('LOCKED'))reject(Error('Mutex holder exited before acquiring the lock'));});
  });
  expect((await admin.api.get('/customers/index.php')).status()).toBe(200);
  secondary=await session(playwright,'qa_none');
  expect((await secondary.api.post('/logout.php',{form:{csrf_token:secondary.csrf},maxRedirects:0})).status()).toBe(303);
  const denied=await admin.api.post('/customers/create.php',{form:{...values,csrf_token:admin.csrf},maxRedirects:0});
  expect(denied.status()).toBe(503);expect(denied.headers()['retry-after']).toBe('30');
  expect(db('SELECT COUNT(*) n FROM customers WHERE inn=?',[values.inn]).rows[0].n).toBe(0);
  holder.stdin.end('release\n');await released;holder=null;
  created=await create(admin.api,admin.csrf,'customers',values);
  expect(db('SELECT COUNT(*) n FROM customers WHERE id=?',[created.id]).rows[0].n).toBe(1);
 }finally{
  if(holder){holder.stdin.end('release\n');const timeout=setTimeout(()=>holder.kill(),5000);try{await released;}finally{clearTimeout(timeout);}}
  if(created)db("DELETE FROM audit_events WHERE section='customers' AND record_id=?",[created.id]);db('DELETE FROM customers WHERE inn=?',[values.inn]);
  if(secondary)await secondary.api.dispose();await admin.api.dispose();
 }
});

test('orphan scan and cleanup distinguish old, fresh and attached documents',async({playwright})=>{
 const {api,csrf}=await session(playwright);const old=privateFile('old'),fresh=privateFile('fresh',false),attached=privateFile('attached');let ref;
 try{
  ref=await ownedContract(api,csrf,[attached.relative]);const listed=await scan(api);
  expect(listed).toContain(old.relative);expect(listed).not.toContain(fresh.relative);expect(listed).not.toContain(attached.relative);
  const removed=await clean(api,csrf,[old.relative]);expect(removed.status()).toBe(200);expect((await removed.json()).deleted).toBe(1);expect(fs.existsSync(old.absolute)).toBe(false);
  const tooNew=await clean(api,csrf,[fresh.relative]);expect(tooNew.status()).toBe(409);expect(fs.existsSync(fresh.absolute)).toBe(true);
  const used=await clean(api,csrf,[attached.relative]);expect(used.status()).toBe(409);expect(fs.existsSync(attached.absolute)).toBe(true);
  expect(db('SELECT dokumenty FROM contracts WHERE id=?',[ref.contract]).rows[0].dokumenty).toContain(attached.relative);
 }finally{removeContract(ref);removeFiles([old,fresh,attached]);await api.dispose();}
});

test('invalid or unknown paths reject the entire cleanup batch without partial deletion',async({playwright})=>{
 const {api,csrf}=await session(playwright);const first=privateFile('first');
 try{
  for(const [bad,status] of [['contracts/dogovora/../../.env',400],['contracts/dogovora/%2e%2e%2f.env',400],['contracts/dogovora/maintenance_missing_'+id()+'.txt',404]]){
   const r=await clean(api,csrf,[first.relative,bad]);expect(r.status()).toBe(status);expect((await r.json()).success).toBe(false);expect(fs.existsSync(first.absolute)).toBe(true);
  }
  expect(await scan(api)).toContain(first.relative);
 }finally{removeFiles([first]);await api.dispose();}
});

test('a document attached after the scan is protected when a stale cleanup list is submitted',async({playwright})=>{
 const {api,csrf}=await session(playwright);const first=privateFile('batch_first'),becameUsed=privateFile('became_used');let ref;
 try{
  ref=await ownedContract(api,csrf);const listed=await scan(api);expect(listed).toContain(first.relative);expect(listed).toContain(becameUsed.relative);
  db('UPDATE contracts SET dokumenty=? WHERE id=?',[JSON.stringify([becameUsed.relative]),ref.contract]);
  const r=await clean(api,csrf,[first.relative,becameUsed.relative]);expect(r.status()).toBe(409);expect((await r.json()).success).toBe(false);
  expect(fs.existsSync(first.absolute)).toBe(true);expect(fs.existsSync(becameUsed.absolute)).toBe(true);
  expect(await scan(api)).not.toContain(becameUsed.relative);
 }finally{removeContract(ref);removeFiles([first,becameUsed]);await api.dispose();}
});

test('maintenance and synchronization require administrative rights, POST and CSRF',async({playwright})=>{
 const admin=await session(playwright),limited=await session(playwright,'qa_none');const old=privateFile('guarded');
 try{
  expect((await limited.api.get('/settings/check_orphaned_files.php',{maxRedirects:0})).status()).toBe(403);
  expect((await clean(limited.api,limited.csrf,[old.relative])).status()).toBe(403);
  expect((await limited.api.post('/sync_executors.php',{form:{csrf_token:limited.csrf},maxRedirects:0})).status()).toBe(403);
  expect((await admin.api.get('/settings/clean_orphaned_files.php',{maxRedirects:0})).status()).toBe(405);
  expect((await admin.api.get('/sync_executors.php',{maxRedirects:0})).status()).toBe(405);
  for(const csrf of [null,'incorrect-token']){
   const headers=csrf?{'X-CSRF-Token':csrf}:{};
   expect((await admin.api.post('/settings/clean_orphaned_files.php',{data:{files:[old.relative]},headers,maxRedirects:0})).status()).toBe(403);
   expect((await admin.api.post('/sync_executors.php',{form:csrf?{csrf_token:csrf}:{},maxRedirects:0})).status()).toBe(403);
  }
  expect(fs.existsSync(old.absolute)).toBe(true);
 }finally{removeFiles([old]);await admin.api.dispose();await limited.api.dispose();}
});

test('legacy synchronization cannot reactivate/import credentials; existing accounts and rights stay unchanged',async({playwright})=>{
 const {api,csrf}=await session(playwright);const employees=[],accounts=[];
 try{
  const hash=db('SELECT password FROM users WHERE username=?',['qa_admin']).rows[0].password;
  for(const kind of ['missing_legacy_active','existing_active','existing_inactive','missing_null_active']){
   const name='qa_sync_'+id(),active=!kind.endsWith('inactive');
   const employee=Number(db("INSERT INTO executors (login_ispolnitelya,parol_ispolnitelya,fio_ispolnitelya,dolzhnost_ispolnitelya,telefon,email,status) VALUES (?,?,?,?,?,?,?)",[kind==='missing_null_active'?null:name,kind==='missing_null_active'?null:hash,name,'QA Position','+70000000000',name+'@example.invalid',active?'Работает':'Не работает']).lastId);employees.push(employee);
   if(kind.startsWith('existing'))accounts.push(Number(db("INSERT INTO users (username,password,role,executor_id,is_active,access_tenders,access_tenders_write) VALUES (?,?,'Пользователь',?,?,1,1)",[name,hash,employee,active?1:0]).lastId));
  }
  const before=db('SELECT * FROM users WHERE executor_id IN (?,?,?,?) ORDER BY id',employees).rows;
  for(let n=0;n<2;n++){const r=await api.post('/sync_executors.php',{form:{csrf_token:csrf},maxRedirects:0});expect(r.status()).toBe(303);expect(r.headers().location).toContain('/users/add.php');}
  const after=db('SELECT * FROM users WHERE executor_id IN (?,?,?,?) ORDER BY id',employees).rows;expect(after).toEqual(before);expect(after).toHaveLength(2);
  for(const employee of [employees[0],employees[3]])expect(db('SELECT COUNT(*) n FROM users WHERE executor_id=?',[employee]).rows[0].n).toBe(0);
 }finally{for(const account of accounts){db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[account]);db('DELETE FROM users WHERE id=?',[account]);}for(const employee of employees)db('DELETE FROM executors WHERE id=?',[employee]);await api.dispose();}
});
