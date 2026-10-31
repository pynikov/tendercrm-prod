const {test,expect}=require('@playwright/test');
const crypto=require('node:crypto');
const {session,db,token}=require('./helpers');
const {payload,create}=require('./fixtures');

const fingerprint=value=>crypto.createHash('sha256').update(JSON.stringify(value)).digest('hex');
const accountRow=id=>db('SELECT * FROM users WHERE id=?',[id]).rows[0];
const employeeRow=id=>db('SELECT * FROM executors WHERE id=?',[id]).rows[0];
const ownAudit=id=>db("SELECT * FROM audit_events WHERE section='users' AND record_id=? ORDER BY id",[id]).rows;
const secretKey=/password|parol|hash|csrf|token|secret/i;
function assertRedacted(value){
 if(!value||typeof value!=='object')return;
 for(const [key,child]of Object.entries(value)){
  expect(secretKey.test(key),'audit must not contain credential fields').toBe(false);
  assertRedacted(child);
 }
}

async function login(playwright,username,password,clients){
 const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL});
 clients.push(api);
 const first=await api.get('/');expect(first.status()).toBe(200);
 const result=await api.post('/',{form:{login:username,password,csrf_token:token(await first.text())},maxRedirects:0});
 return {api,status:result.status()};
}

for(const readonly of [false,true]){
 test(`own password validates atomically, revokes both sessions and preserves legacy credentials${readonly?' for a read-only account':''}`,async({playwright})=>{
  test.setTimeout(180000);
  // This spec creates and tears down only local synthetic records. Never run on a public host.
  if(!process.env.TENDERCRM_TEST_URL)throw Error('Explicit isolated TENDERCRM_TEST_URL required');
  const base=new URL(process.env.TENDERCRM_TEST_URL);
  if(!['127.0.0.1','localhost','[::1]'].includes(base.hostname))throw Error('Loopback QA required');
  const suffix=crypto.randomBytes(8).toString('hex');
  const username='qa_profile_'+suffix;
  const initialPassword='Old!'+crypto.randomBytes(18).toString('hex');
  const newPassword='New!'+crypto.randomBytes(18).toString('hex');
  const employeeData={...payload('executors'),fio_ispolnitelya:'QA профиль '+suffix,
   email:'qa_profile_'+suffix+'@example.invalid'};
  let admin,employee,user;
  const clients=[];
  try{
   admin=await session(playwright);
   employee=await create(admin.api,admin.csrf,'executors',employeeData);
   const added=await admin.api.post('/users/add.php',{form:{username,password:initialPassword,
    password_confirm:initialPassword,role:'Пользователь',executor_id:String(employee.id),
    is_read_only:readonly?'1':'0',csrf_token:admin.csrf},maxRedirects:0});
   expect(added.status()).toBe(303);
   const created=db('SELECT * FROM users WHERE username=?',[username]).rows;
   expect(created.length).toBe(1);user=created[0];
   expect(Number(user.executor_id)).toBe(Number(employee.id));
   expect(Number(user.is_read_only)).toBe(readonly?1:0);
   // Simulate an imported legacy profile on this OWN synthetic row. A subsequent
   // own-password change must never mirror a new hash into employee credentials.
   const legacyLogin='qa_l_'+suffix;
   expect(db('UPDATE executors SET login_ispolnitelya=?,parol_ispolnitelya=? WHERE id=? AND fio_ispolnitelya=?',
    [legacyLogin,user.password,employee.id,employeeData.fio_ispolnitelya]).changed).toBe(1);
   const first=await login(playwright,username,initialPassword,clients);
   const second=await login(playwright,username,initialPassword,clients);
   expect(first.status).toBe(303);expect(second.status).toBe(303);
   const page=await first.api.get('/profile.php');expect(page.status()).toBe(200);
   expect((await second.api.get('/profile.php')).status()).toBe(200);
   const csrf=token(await page.text());
   const before=accountRow(user.id),legacyBefore=employeeRow(employee.id);
   const beforeHash=fingerprint(before),legacyFingerprint=fingerprint(legacyBefore),auditFingerprint=fingerprint(ownAudit(user.id));
   const invalidCases=[
    {label:'wrong current password',current_password:'Wrong!'+suffix,password:newPassword,password_confirm:newPassword},
    {label:'confirmation mismatch',current_password:initialPassword,password:newPassword,password_confirm:newPassword+'!'},
    {label:'under 12 bytes',current_password:initialPassword,password:'x'.repeat(11),password_confirm:'x'.repeat(11)},
    {label:'over 72 ASCII bytes',current_password:initialPassword,password:'x'.repeat(73),password_confirm:'x'.repeat(73)},
    {label:'over 72 UTF-8 bytes despite 37 characters',current_password:initialPassword,password:'я'.repeat(37),password_confirm:'я'.repeat(37)}
   ];
   for(const {label,...input}of invalidCases){
    const response=await first.api.post('/profile.php',{form:{...input,csrf_token:csrf},maxRedirects:0});
    expect(response.status(),label).toBe(422);
    expect((await response.text()).includes('role="alert"'),label).toBe(true);
    expect(fingerprint(accountRow(user.id)),label+' changes no account field').toBe(beforeHash);
    expect(fingerprint(employeeRow(employee.id)),label+' changes no legacy field').toBe(legacyFingerprint);
    expect(fingerprint(ownAudit(user.id)),label+' creates no audit mutation').toBe(auditFingerprint);
    expect((await second.api.get('/profile.php')).status()).toBe(200);
   }
   const changed=await first.api.post('/profile.php',{form:{current_password:initialPassword,
    password:newPassword,password_confirm:newPassword,csrf_token:csrf},maxRedirects:0});
   expect(changed.status()).toBe(303);const loginTarget=new URL(changed.headers().location,changed.url());expect(loginTarget.origin).toBe(new URL(changed.url()).origin);expect(loginTarget.pathname+loginTarget.search+loginTarget.hash).toBe('/');
   const after=accountRow(user.id);
   expect(after.password===before.password,'new password must replace the user hash').toBe(false);
   expect(/^\$2[aby]\$12\$/.test(after.password),'new hash uses fixed bcrypt cost 12').toBe(true);
   expect(Number(after.revision)).toBe(Number(before.revision)+1);
   const unchangedFields=row=>Object.fromEntries(Object.entries(row).filter(([key])=>!['password','revision','updated_at'].includes(key)));
   expect(fingerprint(unchangedFields(after))).toBe(fingerprint(unchangedFields(before)));
   expect(fingerprint(employeeRow(employee.id)),'entire legacy employee row must remain unchanged').toBe(legacyFingerprint);
   for(const api of [first.api,second.api]){
    const revoked=await api.get('/profile.php',{maxRedirects:0});
    expect(revoked.status()).toBe(303);const target=new URL(revoked.headers().location,revoked.url());expect(target.origin).toBe(new URL(revoked.url()).origin);expect(target.pathname+target.search+target.hash).toBe('/');
   }
   const staleLogin=await login(playwright,username,initialPassword,clients);expect(staleLogin.status).toBe(200);
   const freshLogin=await login(playwright,username,newPassword,clients);expect(freshLogin.status).toBe(303);
   expect((await freshLogin.api.get('/profile.php')).status()).toBe(200);
   const events=ownAudit(user.id).filter(event=>event.action==='password_change');
   expect(events.length).toBe(1);
   expect(Number(events[0].actor_user_id)).toBe(Number(user.id));
   expect(Number(events[0].record_id)).toBe(Number(user.id));
   expect(Number(events[0].revision)).toBe(Number(after.revision));
   expect(Number(JSON.parse(events[0].before_data).revision)).toBe(Number(before.revision));
   expect(Number(JSON.parse(events[0].after_data).revision)).toBe(Number(after.revision));
   for(const column of ['before_data','after_data','changes'])assertRedacted(JSON.parse(events[0][column]));
   const serialized=JSON.stringify(events);
   for(const secret of [initialPassword,newPassword,before.password,after.password,legacyBefore.parol_ispolnitelya]){
    expect(serialized.includes(secret),'audit must not contain plaintext or hash values').toBe(false);
   }
  }finally{
   // Recover IDs even when an assertion fails immediately after a successful POST.
   try{
    const accounts=db('SELECT id FROM users WHERE username=?',[username]).rows;
    for(const owned of accounts){
     db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[owned.id]);
     db('DELETE FROM users WHERE id=? AND username=?',[owned.id,username]);
    }
    const employees=db('SELECT id FROM executors WHERE fio_ispolnitelya=?',[employeeData.fio_ispolnitelya]).rows;
    for(const owned of employees){
     db("DELETE FROM audit_events WHERE section='executors' AND record_id=?",[owned.id]);
     db('DELETE FROM executors WHERE id=? AND fio_ispolnitelya=?',[owned.id,employeeData.fio_ispolnitelya]);
    }
   }finally{
    for(const api of clients)await api.dispose();
    if(admin)await admin.api.dispose();
   }
  }
 });
}
