const {test,expect}=require('@playwright/test');
const crypto=require('crypto');
const {session,db,token}=require('./helpers');
const sections=['tenders','customers','executors','contracts','bank_guarantees','commercial_offers'];
const tag=()=>crypto.randomBytes(7).toString('hex');
const account=()=>({username:'qa_user_'+tag(),password:'Qa!'+crypto.randomBytes(12).toString('hex'),role:'Пользователь'});
const snapshot=id=>db('SELECT * FROM users WHERE id=?',[id]).rows[0];
async function loginAs(playwright,value){
 const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107'});
 const first=await api.get('/login.php');const csrf=token(await first.text());
 const result=await api.post('/login.php',{form:{login:value.username,password:value.password,csrf_token:csrf},maxRedirects:0});
 return {api,status:result.status()};
}
async function add(admin,value){
 const result=await admin.api.post('/users/add.php',{form:{...value,password_confirm:value.password,executor_id:'',csrf_token:admin.csrf},maxRedirects:0});
 expect([302,303]).toContain(result.status());
 const user=db('SELECT * FROM users WHERE username=?',[value.username]).rows;expect(user).toHaveLength(1);return user[0];
}
async function edit(admin,id,value,rights={}){
 return admin.api.post('/users/edit.php?id='+id,{form:{username:value.username,password:'',password_confirm:'',role:value.role,_revision:String(snapshot(id).revision),...rights,csrf_token:admin.csrf},maxRedirects:0});
}

test.describe('Administrative user lifecycle and granular rights',()=>{
 test('add, all six rights, immediate permission refresh, freeze/reactivate, password reset, delete',async({playwright})=>{
  test.setTimeout(240000);const admin=await session(playwright),value=account();value.password='A'.repeat(12);let user;const clients=[];
  try{
   user=await add(admin,value);expect(user.role).toBe('Пользователь');expect(Number(user.is_active)).toBe(1);for(const section of sections)expect(Number(user['access_'+section])).toBe(0);
   let current=await loginAs(playwright,value);clients.push(current.api);expect(current.status).toBe(303);
   for(const allowed of sections){
    expect([302,303]).toContain((await edit(admin,user.id,value,{['access_'+allowed]:'1'})).status());
    const saved=snapshot(user.id);for(const section of sections)expect(Number(saved['access_'+section])).toBe(section===allowed?1:0);
    // Reuse one live session: changed permissions must apply on its next request.
    for(const section of sections)expect((await current.api.get('/'+section+'/index.php',{maxRedirects:0})).status(),section+' while allowed '+allowed).toBe(section===allowed?200:403);
    expect((await current.api.get('/responsible_persons/index.php',{maxRedirects:0})).status()).toBe(allowed==='customers'?200:403);
    expect((await current.api.get('/settings.php',{maxRedirects:0})).status()).toBe(403);
   }
   const zero=Object.fromEntries(sections.map(x=>['access_'+x,'0']));expect([302,303]).toContain((await edit(admin,user.id,value,zero)).status());
   for(const section of sections){expect(Number(snapshot(user.id)['access_'+section])).toBe(0);expect((await current.api.get('/'+section+'/index.php',{maxRedirects:0})).status()).toBe(403);}
   expect((await admin.api.post('/users/toggle.php',{form:{id:user.id,_revision:String(snapshot(user.id).revision),csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(303);expect(Number(snapshot(user.id).is_active)).toBe(0);
   expect((await current.api.get('/index.php',{maxRedirects:0})).status()).toBe(303);
   const inactive=await loginAs(playwright,value);clients.push(inactive.api);expect(inactive.status).toBe(200);
   expect((await admin.api.post('/users/toggle.php',{form:{id:user.id,_revision:String(snapshot(user.id).revision),csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(303);expect(Number(snapshot(user.id).is_active)).toBe(1);
   current=await loginAs(playwright,value);clients.push(current.api);expect(current.status).toBe(303);
   const password='B'.repeat(72);
   expect([302,303]).toContain((await admin.api.post('/users/edit.php?id='+user.id,{form:{username:value.username,role:'Пользователь',password,password_confirm:password,_revision:String(snapshot(user.id).revision),csrf_token:admin.csrf},maxRedirects:0})).status());
   expect((await current.api.get('/index.php',{maxRedirects:0})).status()).toBe(303);
   const stale=await loginAs(playwright,value);clients.push(stale.api);expect(stale.status).toBe(200);
   const fresh=await loginAs(playwright,{...value,password});clients.push(fresh.api);expect(fresh.status).toBe(303);
   expect((await admin.api.post('/users/delete.php',{form:{id:user.id,_revision:String(snapshot(user.id).revision),csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(303);expect(snapshot(user.id)).toBeUndefined();
   expect((await fresh.api.get('/index.php',{maxRedirects:0})).status()).toBe(303);
  }finally{if(user){db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[user.id]);db('DELETE FROM users WHERE id=? AND username=?',[user.id,value.username]);}for(const client of clients)await client.dispose();await admin.api.dispose();}
 });

 test('add rejects duplicates, invalid names, byte-length passwords, mismatches and malformed arrays without mutation',async({playwright})=>{
  test.setTimeout(180000);const admin=await session(playwright);const value=account();let user;
  try{
   user=await add(admin,value);const before=snapshot(user.id);
   const duplicate=await admin.api.post('/users/add.php',{form:{...value,password_confirm:value.password,csrf_token:admin.csrf},maxRedirects:0});expect(duplicate.status()).toBe(422);expect((await duplicate.text()).includes('уже используется')).toBe(true);expect(snapshot(user.id)).toEqual(before);
   for(const [field,bad,message] of [['username','ab','Логин'],['username','../invalid','Логин'],['username','x'.repeat(51),'Логин'],['password','x'.repeat(11),'12 до 72'],['password','x'.repeat(73),'12 до 72'],['password','я'.repeat(37),'12 до 72'],['password_confirm','mismatching','не совпадают'],['role','root','корректную роль']]){
    const candidate={...account()};candidate.password_confirm=candidate.password;candidate[field]=bad;
    if(field==='password')candidate.password_confirm=bad;
    const response=await admin.api.post('/users/add.php',{form:{...candidate,csrf_token:admin.csrf},maxRedirects:0});expect(response.status()).toBe(422);expect((await response.text()).includes(message),field+' invalid').toBe(true);expect(db('SELECT COUNT(*) n FROM users WHERE username=?',[candidate.username]).rows[0].n).toBe(0);
   }
   for(const field of ['username','password','password_confirm','role','executor_id']){
    const candidate={...account()};candidate.password_confirm=candidate.password;delete candidate[field];candidate[field+'[]']='bad';
    const response=await admin.api.post('/users/add.php',{form:{...candidate,csrf_token:admin.csrf},maxRedirects:0});expect(response.status()).toBe(422);if(candidate.username)expect(db('SELECT COUNT(*) n FROM users WHERE username=?',[candidate.username]).rows[0].n).toBe(0);
   }
   expect(snapshot(user.id)).toEqual(before);
  }finally{if(user){db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[user.id]);db('DELETE FROM users WHERE id=? AND username=?',[user.id,value.username]);}await admin.api.dispose();}
 });

 test('edit rejects malformed rights and short zero/confirmation-only passwords without changing any account field',async({playwright})=>{
  const admin=await session(playwright),value=account();let user;
  try{
   user=await add(admin,value);const before=snapshot(user.id);
   for(const section of sections){
    const response=await edit(admin,user.id,value,{['access_'+section+'[]']:'1'});expect(response.status()).toBe(422);expect(snapshot(user.id)).toEqual(before);
    const invalid=await edit(admin,user.id,value,{['access_'+section]:'on'});expect(invalid.status()).toBe(422);expect(snapshot(user.id)).toEqual(before);
   }
   for(const changed of [{password:'0',password_confirm:'0'},{password:'',password_confirm:'unmatched'},{password:'x'.repeat(73),password_confirm:'x'.repeat(73)},{password:'valid-long-password',password_confirm:'mismatching'}]){
    const response=await admin.api.post('/users/edit.php?id='+user.id,{form:{username:value.username,role:'Пользователь',_revision:String(snapshot(user.id).revision),...changed,csrf_token:admin.csrf},maxRedirects:0});expect(response.status()).toBe(422);expect((await response.text()).includes('role="alert"')).toBe(true);expect(snapshot(user.id)).toEqual(before);
   }
   for(const field of ['username','password','password_confirm','role']){
    const response=await admin.api.post('/users/edit.php?id='+user.id,{form:{username:value.username,password:'',password_confirm:'',role:'Пользователь',_revision:String(snapshot(user.id).revision),[field+'[]']:'bad',csrf_token:admin.csrf},maxRedirects:0});expect(response.status()).toBe(422);expect(snapshot(user.id)).toEqual(before);
   }
  }finally{if(user){db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[user.id]);db('DELETE FROM users WHERE id=? AND username=?',[user.id,value.username]);}await admin.api.dispose();}
 });

 test('missing, malformed and unknown user IDs use explicit errors and never change an existing account',async({playwright})=>{
  const admin=await session(playwright),value=account();let user;
  try{
   user=await add(admin,value);const before=snapshot(user.id);
   for(const suffix of ['', '?id=0','?id=-1','?id=1abc','?id[]=1']){
    expect((await admin.api.get('/users/edit.php'+suffix,{maxRedirects:0})).status()).toBe(400);
    for(const endpoint of ['edit','toggle','delete'])expect((await admin.api.post('/users/'+endpoint+'.php'+suffix,{form:{username:value.username,role:'Пользователь',csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(400);
   }
   expect((await admin.api.get('/users/edit.php?id=999999999',{maxRedirects:0})).status()).toBe(404);
   for(const endpoint of ['edit','toggle','delete'])expect((await admin.api.post('/users/'+endpoint+'.php?id=999999999',{form:{username:value.username,role:'Пользователь',csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(404);
   expect(snapshot(user.id)).toEqual(before);
  }finally{if(user){db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[user.id]);db('DELETE FROM users WHERE id=? AND username=?',[user.id,value.username]);}await admin.api.dispose();}
 });
});
