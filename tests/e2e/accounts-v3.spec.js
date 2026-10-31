const {test,expect}=require('@playwright/test');
const crypto=require('node:crypto'),path=require('node:path'),{execFileSync}=require('node:child_process');
const {session,db,token}=require('./helpers');const {payload,create,purgeFixtures}=require('./fixtures');
const sections=['tenders','customers','executors','contracts','bank_guarantees','commercial_offers'];
const unique=()=>crypto.randomBytes(7).toString('hex');
const value=extra=>({username:'qa_v3_'+unique(),password:'Q!'+crypto.randomBytes(14).toString('hex'),role:'Пользователь',...extra});
const snapshot=id=>db('SELECT * FROM users WHERE id=?',[id]).rows[0];
async function add(admin,data,owned){const r=await admin.api.post('/users/add.php',{form:{...data,password_confirm:data.password,csrf_token:admin.csrf},maxRedirects:0});const row=db('SELECT * FROM users WHERE username=?',[data.username]).rows[0];if(row)owned.push({id:Number(row.id),username:row.username});expect(r.status()).toBe(303);expect(row).toBeTruthy();expect(String(row.password).slice(0,7)).toBe('$2y$12$');return row;}
async function edit(admin,user,data={},revision){return admin.api.post('/users/edit.php?id='+user.id,{form:{username:user.username,role:user.role,password:'',password_confirm:'',_revision:String(revision??snapshot(user.id).revision),...data,csrf_token:admin.csrf},maxRedirects:0});}
async function login(playwright,data){const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8109'});const r=await api.get('/login.php');const first=await api.post('/login.php',{form:{login:data.username,password:data.password,csrf_token:token(await r.text())},maxRedirects:0});expect(first.status()).toBe(303);const home=await api.get('/index.php');return {api,csrf:token(await home.text())};}
function cleanup(owned){for(const user of owned.reverse()){db("DELETE FROM audit_events WHERE section='users' AND record_id=?",[user.id]);db('DELETE FROM users WHERE id=? AND username=?',[user.id,user.username]);}}

test.describe('Accounts v3: revision, explicit links and independent actions',()=>{
 test('missing employee field preserves link; explicit empty unlinks; identity/password changes never mirror legacy fields',async({playwright})=>{
  const admin=await session(playwright),owned=[],records=[],clients=[];try{
   const employee=await create(admin.api,admin.csrf,'executors',payload('executors'));records.push(['executors',employee.id]);const data=value({executor_id:String(employee.id)}),user=await add(admin,data,owned),legacy=db('SELECT login_ispolnitelya,parol_ispolnitelya FROM executors WHERE id=?',[employee.id]).rows[0];
   const duplicate=value({executor_id:String(employee.id)});const duplicateResponse=await admin.api.post('/users/add.php',{form:{...duplicate,password_confirm:duplicate.password,csrf_token:admin.csrf},maxRedirects:0});expect(duplicateResponse.status()).toBe(422);expect(db('SELECT id FROM users WHERE username=?',[duplicate.username]).rows).toHaveLength(0);
   const password='я'.repeat(6),username=data.username+'_renamed';expect(Buffer.byteLength(password)).toBe(12);const r=await edit(admin,user,{username,password,password_confirm:password});expect(r.status()).toBe(303);owned[0].username=username;expect(Number(snapshot(user.id).executor_id)).toBe(Number(employee.id));expect(db('SELECT login_ispolnitelya,parol_ispolnitelya FROM executors WHERE id=?',[employee.id]).rows[0]).toEqual(legacy);const fresh=await login(playwright,{username,password});clients.push(fresh.api);
   expect((await edit(admin,{...user,username},{executor_id:''})).status()).toBe(303);expect(snapshot(user.id).executor_id).toBeNull();expect(db('SELECT login_ispolnitelya,parol_ispolnitelya FROM executors WHERE id=?',[employee.id]).rows[0]).toEqual(legacy);
  }finally{for(const c of clients)await c.dispose();cleanup(owned);purgeFixtures(records);await admin.api.dispose();}
 });

 test('stale edit/toggle/delete return409 and retain old form revision; missing and malformed tokens422 never mutate',async({playwright})=>{
  const admin=await session(playwright),owned=[];try{const data=value(),user=await add(admin,data,owned),oldRevision=Number(user.revision);expect((await edit(admin,user,{access_customers:'1'})).status()).toBe(303);const after=snapshot(user.id);expect(Number(after.revision)).toBe(oldRevision+1);
   const desired=data.username+'_stale',response=await edit(admin,user,{username:desired},oldRevision);expect(response.status()).toBe(409);const html=await response.text();expect(html).toContain('name="_revision" value="'+oldRevision+'"');expect(html).toContain('value="'+desired+'"');expect(html).toContain('Открыть актуальную форму');expect(snapshot(user.id)).toEqual(after);
   for(const endpoint of ['toggle','delete']){const r=await admin.api.post('/users/'+endpoint+'.php?id='+user.id,{form:{_revision:String(oldRevision),csrf_token:admin.csrf},maxRedirects:0});expect(r.status()).toBe(409);expect(snapshot(user.id)).toEqual(after);}
   for(const raw of [undefined,'0','-1','bad'])for(const endpoint of ['edit','toggle','delete']){const form={username:data.username,role:'Пользователь',csrf_token:admin.csrf};if(raw!==undefined)form._revision=raw;const r=await admin.api.post('/users/'+endpoint+'.php?id='+user.id,{form,maxRedirects:0});expect(r.status()).toBe(422);if(endpoint==='edit'&&raw===undefined)expect(await r.text()).toContain('name="_revision" value=""');expect(snapshot(user.id)).toEqual(after);}
   const array=await admin.api.post('/users/edit.php?id='+user.id,{form:{username:data.username,role:'Пользователь','_revision[]':'1',csrf_token:admin.csrf},maxRedirects:0});expect(array.status()).toBe(422);expect(snapshot(user.id)).toEqual(after);
  }finally{cleanup(owned);await admin.api.dispose();}
 });

 test('readonly Administrator and Observer server-deny all mutations while own profile remains available',async({playwright})=>{
  const admin=await session(playwright),owned=[],records=[],clients=[];try{
   const targetData=value(),target=await add(admin,targetData,owned),customer=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',customer.id]);const original=snapshot(target.id);
   for(const role of ['Администратор','Пользователь']){const data=value({role,is_read_only:'1',...Object.fromEntries(sections.map(s=>['access_'+s,'1']))});await add(admin,data,owned);const actor=await login(playwright,data);clients.push(actor.api);expect((await actor.api.get('/profile.php')).status()).toBe(200);const settings=await actor.api.get('/settings.php',{maxRedirects:0});expect(settings.status()).toBe(role==='Администратор'?200:403);
    for(const endpoint of ['edit','toggle','delete']){const r=await actor.api.post('/users/'+endpoint+'.php?id='+target.id,{form:{id:String(target.id),_revision:String(original.revision),username:target.username,role:'Администратор',csrf_token:actor.csrf},maxRedirects:0});expect(r.status()).toBe(403);}
    expect((await actor.api.post('/users/add.php',{form:{username:'never_'+unique(),password:'Never-create-this-password',password_confirm:'Never-create-this-password',role:'Администратор',csrf_token:actor.csrf},maxRedirects:0})).status()).toBe(403);
    expect((await actor.api.post('/customers/delete.php',{form:{id:String(customer.id),_revision:String(customer.revision),csrf_token:actor.csrf},maxRedirects:0})).status()).toBe(403);expect((await actor.api.get('/customers/index.php')).status()).toBe(200);expect((await actor.api.get('/customers/create.php',{maxRedirects:0})).status()).toBe(403);expect(snapshot(target.id)).toEqual(original);expect(db('SELECT archived_at FROM customers WHERE id=?',[customer.id]).rows[0].archived_at).toBeNull();
   }
  }finally{for(const c of clients)await c.dispose();purgeFixtures(records);cleanup(owned);await admin.api.dispose();}
 });

 test('all six sections independently enforce read/write/archive and refresh rights in an existing session',async({playwright})=>{
  test.setTimeout(240000);const admin=await session(playwright),owned=[],records=[],clients=[];try{
   const data=value({ ...Object.fromEntries(sections.map(s=>['access_'+s,'1'])) }),user=await add(admin,data,owned),actor=await login(playwright,data);clients.push(actor.api);const identities={tenders:'obekt_zakupki',customers:'polnoe_naimenovanie',executors:'fio_ispolnitelya',contracts:'predmet_dogovora',bank_guarantees:'bank_garant',commercial_offers:'tema_predlozheniya'};
   for(const section of sections){expect((await actor.api.get('/'+section+'/index.php')).status()).toBe(200);expect((await actor.api.get('/'+section+'/create.php',{maxRedirects:0})).status()).toBe(403);expect((await actor.api.post('/'+section+'/create.php',{form:{_save_draft:'1',[identities[section]]:'denied_'+unique(),csrf_token:actor.csrf},maxRedirects:0})).status()).toBe(403);}
   for(const section of sections){expect((await edit(admin,user,{['access_'+section]:'1',['access_'+section+'_write']:'1'})).status()).toBe(303);expect((await actor.api.get('/'+section+'/create.php')).status()).toBe(200);const name='qa_action_'+unique(),identity=identities[section];expect((await actor.api.post('/'+section+'/create.php',{form:{_save_draft:'1',[identity]:name,csrf_token:actor.csrf},maxRedirects:0})).status()).toBe(303);const row=db('SELECT * FROM `'+section+'` WHERE `'+identity+'`=?',[name]).rows[0];expect(row).toBeTruthy();records.push([section,row.id]);
    expect((await actor.api.post('/'+section+'/delete.php',{form:{id:String(row.id),_revision:String(row.revision),csrf_token:actor.csrf},maxRedirects:0})).status()).toBe(403);
    expect((await edit(admin,user,{['access_'+section]:'1',['access_'+section+'_delete']:'1'})).status()).toBe(303);expect((await actor.api.get('/'+section+'/create.php',{maxRedirects:0})).status()).toBe(403);expect((await actor.api.post('/'+section+'/delete.php',{form:{id:String(row.id),_revision:String(row.revision),csrf_token:actor.csrf},maxRedirects:0})).status()).toBe(303);expect(db('SELECT archived_at FROM `'+section+'` WHERE id=?',[row.id]).rows[0].archived_at).not.toBeNull();for(const other of sections.filter(x=>x!==section))expect((await actor.api.get('/'+other+'/index.php',{maxRedirects:0})).status()).toBe(403);
   }
  }finally{for(const c of clients)await c.dispose();purgeFixtures(records);cleanup(owned);await admin.api.dispose();}
 });

 test('reactivation rejects unavailable employee, omitted link stays historical, explicit unlink enables separate account',async({playwright})=>{
  const admin=await session(playwright),owned=[],records=[];try{const employeeData=payload('executors'),employee=await create(admin.api,admin.csrf,'executors',employeeData);records.push(['executors',employee.id]);const data=value({executor_id:String(employee.id)}),user=await add(admin,data,owned);
   let r=await admin.api.post('/users/toggle.php',{form:{id:String(user.id),_revision:String(snapshot(user.id).revision),csrf_token:admin.csrf},maxRedirects:0});expect(r.status()).toBe(303);expect(Number(snapshot(user.id).is_active)).toBe(0);
   const erow=db('SELECT revision FROM executors WHERE id=?',[employee.id]).rows[0];r=await admin.api.post('/executors/edit.php?id='+employee.id,{form:{...employeeData,status:'Не работает',_revision:String(erow.revision),csrf_token:admin.csrf},maxRedirects:0});expect(r.status()).toBe(303);const frozen=snapshot(user.id);
   r=await admin.api.post('/users/toggle.php?id='+user.id,{form:{_revision:String(frozen.revision),csrf_token:admin.csrf},maxRedirects:0});expect(r.status()).toBe(422);expect(snapshot(user.id)).toEqual(frozen);
   expect((await edit(admin,user,{})).status()).toBe(303);expect(Number(snapshot(user.id).executor_id)).toBe(Number(employee.id));expect((await edit(admin,user,{executor_id:''})).status()).toBe(303);expect(snapshot(user.id).executor_id).toBeNull();r=await admin.api.post('/users/toggle.php',{form:{id:String(user.id),_revision:String(snapshot(user.id).revision),csrf_token:admin.csrf},maxRedirects:0});expect(r.status()).toBe(303);expect(Number(snapshot(user.id).is_active)).toBe(1);
  }finally{cleanup(owned);purgeFixtures(records);await admin.api.dispose();}
 });

 test('all action flags validate scalars; write/delete without read normalize to zero; duplicate names and malformed modes422',async({playwright})=>{
  const admin=await session(playwright),owned=[];try{const data=value(),user=await add(admin,data,owned),before=snapshot(user.id);
   for(const section of sections)for(const suffix of ['','_write','_delete']){const key='access_'+section+suffix;for(const invalid of [{[key+'[]']:'1'},{[key]:'on'}]){expect((await edit(admin,user,invalid)).status()).toBe(422);expect(snapshot(user.id)).toEqual(before);}}
   for(const bad of [{'is_read_only[]':'1'},{is_read_only:'on'},{executor_id:'0'},{executor_id:'-1'},{'executor_id[]':'1'}]){expect((await edit(admin,user,bad)).status()).toBe(422);expect(snapshot(user.id)).toEqual(before);}
   const flags=Object.fromEntries(sections.flatMap(s=>[['access_'+s+'_write','1'],['access_'+s+'_delete','1']]));expect((await edit(admin,user,flags)).status()).toBe(303);const after=snapshot(user.id);for(const section of sections)expect(Number(after['access_'+section])+Number(after['access_'+section+'_write'])+Number(after['access_'+section+'_delete'])).toBe(0);
  }finally{cleanup(owned);await admin.api.dispose();}
 });

 test('validation preserves unchecked rights/readonly and the submitted revision without echoing password or forged identity',async({playwright})=>{
  const admin=await session(playwright),owned=[];try{const data=value({is_read_only:'1',access_customers:'1',access_customers_write:'1'}),user=await add(admin,data,owned),before=snapshot(user.id);
   const r=await edit(admin,user,{id:'999999999',username:data.username+'_pending',password:'short',password_confirm:'short'});expect(r.status()).toBe(422);const html=await r.text();expect(html.match(/name="is_read_only"[^>]*>/)?.[0]).not.toContain('checked');for(const key of ['access_customers','access_customers_write'])expect(html.match(new RegExp('name="'+key+'"[^>]*>'))?.[0]).not.toContain('checked');expect(html).toContain('value="'+data.username+'_pending"');expect(html).toContain('name="_revision" value="'+before.revision+'"');expect(html).not.toContain('value="short"');expect(snapshot(user.id)).toEqual(before);
   const stale=await edit(admin,user,{username:data.username+'_pending'},Number(before.revision)+100);expect(stale.status()).toBe(409);expect(await stale.text()).toContain('/users/edit.php?id='+user.id);expect(snapshot(user.id)).toEqual(before);
  }finally{cleanup(owned);await admin.api.dispose();}
 });

 test('NUL password inputs422 without prefix truncation or account mutations',async({playwright})=>{
  const admin=await session(playwright),owned=[],clients=[];try{const data=value(),user=await add(admin,data,owned),before=snapshot(user.id),bad='A'.repeat(12)+'\0suffix';
   const candidate=value({password:bad});const r=await admin.api.post('/users/add.php',{form:{...candidate,password_confirm:bad,csrf_token:admin.csrf},maxRedirects:0});expect(r.status()).toBe(422);expect(db('SELECT id FROM users WHERE username=?',[candidate.username]).rows).toHaveLength(0);
   expect((await edit(admin,user,{password:bad,password_confirm:bad})).status()).toBe(422);expect(snapshot(user.id)).toEqual(before);const actor=await login(playwright,data);clients.push(actor.api);
   for(const form of [{current_password:data.password+'\0suffix',password:'Another-valid-password',password_confirm:'Another-valid-password'},{current_password:data.password,password:bad,password_confirm:bad}]){const result=await actor.api.post('/profile.php',{form:{...form,csrf_token:actor.csrf},maxRedirects:0});expect(result.status()).toBe(422);expect(snapshot(user.id)).toEqual(before);}
  }finally{for(const c of clients)await c.dispose();cleanup(owned);await admin.api.dispose();}
 });

 test('last active administrator errors are422 and never execute writes (isolated PDO model, no real admin changed)',()=>{
  const php=String.raw`
require 'app/security.php';require 'app/accounts.php';
class AccountFixturePDO extends PDO {public bool $active=false;public int $writes=0;public function __construct(){}public function beginTransaction():bool{$this->active=true;return true;}public function inTransaction():bool{return $this->active;}public function rollBack():bool{$this->active=false;return true;}public function prepare(string $sql,array $options=[]):PDOStatement|false{return new AccountFixtureStatement($this,$sql);}public function query(string $sql,?int $fetchMode=null,mixed ...$args):PDOStatement|false{return new AccountFixtureStatement($this,$sql);}}
class AccountFixtureStatement extends PDOStatement {public function __construct(private AccountFixturePDO $pdo,private string $sql){}public function execute(?array $params=null):bool{if(preg_match('/^(?:UPDATE|INSERT|DELETE)/',$this->sql))$this->pdo->writes++;return true;}public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args):array{return[99];}public function fetch(int $mode=PDO::FETCH_DEFAULT,int $orientation=PDO::FETCH_ORI_NEXT,int $offset=0):mixed{return['id'=>99,'username'=>'isolated_admin','role'=>'Администратор','is_active'=>1,'is_read_only'=>0,'revision'=>1,'executor_id'=>null];}}
$_SESSION=['user'=>['id'=>77,'role'=>'Администратор','is_read_only'=>0]];$pdo=new AccountFixturePDO();$statuses=[];
$statuses[]=account_save($pdo,['username'=>'isolated_admin','role'=>'Пользователь','password'=>'','password_confirm'=>'','_revision'=>'1'],99)['status'];
foreach(['toggle','delete'] as $action)$statuses[]=account_change_access($pdo,99,['_revision'=>'1'],$action)['status'];
echo json_encode(['statuses'=>$statuses,'writes'=>$pdo->writes]);`;
  const out=JSON.parse(execFileSync('php',['-r',php],{cwd:path.join(__dirname,'../..'),encoding:'utf8'}));expect(out.statuses).toEqual([422,422,422]);expect(out.writes).toBe(0);
 });
});
