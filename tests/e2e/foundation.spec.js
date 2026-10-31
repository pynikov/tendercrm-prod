const {test,expect,request:requestFactory}=require('@playwright/test');
const {session,db,users,token}=require('./helpers');
const fs=require('node:fs'),path=require('node:path'),crypto=require('node:crypto'),{execFileSync,spawn}=require('node:child_process');
const root=path.resolve(__dirname,'../..');
const tag=()=>crypto.randomBytes(6).toString('hex');
const row=id=>db('SELECT * FROM commercial_offers WHERE id=?',[id]).rows[0];
const fields=(record,overrides={})=>({...Object.fromEntries(['tema_predlozheniya','tip_predlozheniya','data_otpravki','data_otveta','rezultat','primechanie','customer_id','tender_id','record_state'].map(k=>[k,record[k]??''])),_revision:String(record.revision),...overrides});
const storage=()=>execFileSync('php',['-r',"require 'config.php';echo storage_path();"],{cwd:root,encoding:'utf8'}).trim();
async function actor(request,role='Пользователь',write=0,del=0,readonly=0){
 const username='qa_foundation_'+tag();const result=db('INSERT INTO users (username,password,role,is_active,is_read_only,access_commercial_offers,access_commercial_offers_write,access_commercial_offers_delete) SELECT ?,password,?,1,?,1,?,? FROM users WHERE username=?',[username,role,readonly,write,del,users().qa_admin.username]);
 let api;try{api=await request.newContext({baseURL:process.env.TENDERCRM_TEST_URL});const first=await api.get('/login.php');
 expect((await api.post('/login.php',{form:{login:username,password:users().qa_admin.password,csrf_token:token(await first.text())},maxRedirects:0})).status()).toBe(303);
 const home=await api.get('/index.php');return {id:Number(result.lastId),api,csrf:token(await home.text())};}catch(error){if(api)await api.dispose();db('DELETE FROM users WHERE id=? AND username=?',[Number(result.lastId),username]);throw error;}
}
async function draft(api,csrf,title,files=false){
 const values={tema_predlozheniya:title,_save_draft:'1',csrf_token:csrf};
 const multipart=new FormData();for(const [key,value]of Object.entries(values))multipart.append(key,value);
 if(files)for(const letter of ['A','B','C'])multipart.append('files[]',new File([`Synthetic ${letter} ${title}`],`${title}_${letter}.txt`,{type:'text/plain'}));
 const response=await api.post('/commercial_offers/create.php',files?{multipart,maxRedirects:0}:{form:values,maxRedirects:0});expect(response.status(),(await response.text()).replace(/<[^>]+>/g,' ').slice(0,150)).toBe(303);
 return db('SELECT * FROM commercial_offers WHERE tema_predlozheniya=?',[title]).rows[0];
}
function cleanup(record,marker){
 const owned=record?[record]:db('SELECT id,tema_predlozheniya FROM commercial_offers WHERE tema_predlozheniya=?',[marker]).rows;for(const item of owned){db("DELETE FROM audit_events WHERE section='commercial_offers' AND record_id=?",[item.id]);db('DELETE FROM commercial_offers WHERE id=? AND tema_predlozheniya=?',[item.id,marker]);}
 const directory=path.join(storage(),'commercial_offers/docs');if(fs.existsSync(directory))for(const name of fs.readdirSync(directory))if(name.includes(marker)){const file=path.join(directory,name);if(fs.lstatSync(file).isFile()&&!fs.lstatSync(file).isSymbolicLink())fs.unlinkSync(file);}
}
test('two independent clients conflict safely; stable attachments survive history/archive/version restoration',async({playwright,request})=>{
 const admin=await session(playwright),other=await session(playwright);let record;const marker='foundation_'+tag();
 try{
  record=await draft(admin.api,admin.csrf,marker,true);const first={...record},paths=JSON.parse(record.dokumenty);expect(paths).toHaveLength(3);
  const firstPage=await admin.api.get(`/commercial_offers/edit.php?id=${record.id}`),secondPage=await other.api.get(`/commercial_offers/edit.php?id=${record.id}`);expect(firstPage.status()).toBe(200);expect(secondPage.status()).toBe(200);
  expect(await firstPage.text()).toContain('name="_revision"');
  const update=await admin.api.post(`/commercial_offers/edit.php?id=${record.id}`,{form:{...fields(first,{'delete_old[]':paths[0]}),csrf_token:admin.csrf},maxRedirects:0});expect(update.status()).toBe(303);record=row(record.id);expect(Number(record.revision)).toBe(2);
  const stale=await other.api.post(`/commercial_offers/edit.php?id=${record.id}`,{form:{...fields(first,{primechanie:'Unsaved concurrent draft','delete_old[]':paths[1]}),csrf_token:other.csrf},maxRedirects:0});expect(stale.status()).toBe(409);expect(await stale.text()).toContain('Unsaved concurrent draft');expect(row(record.id)).toEqual(record);
  const correct=await other.api.post(`/commercial_offers/edit.php?id=${record.id}`,{form:{...fields(record,{'delete_old[]':paths[1]}),csrf_token:other.csrf},maxRedirects:0});expect(correct.status()).toBe(303);record=row(record.id);expect(JSON.parse(record.dokumenty)).toEqual([paths[2]]);
  for(const relative of paths)expect(fs.existsSync(path.join(storage(),relative))).toBe(true);
  const creation=db("SELECT id FROM audit_events WHERE section='commercial_offers' AND record_id=? AND action='create'",[record.id]).rows[0].id;
  expect((await admin.api.get('/download.php?file='+encodeURIComponent(paths[0]))).status()).toBe(404);
  const historical='/download.php?'+new URLSearchParams({file:paths[0],event:String(creation),record:String(record.id)});const download=await admin.api.get(historical);expect(download.status()).toBe(200);expect(await download.text()).toContain(marker);
  expect((await admin.api.head(historical)).status()).toBe(200);expect((await admin.api.get(historical.replace('record='+record.id,'record=99999999'))).status()).toBe(404);
  const check=await admin.api.get('/settings/check_orphaned_files.php');expect(check.status()).toBe(200);expect(JSON.stringify(await check.json())).not.toContain(paths[0]);
  const restore=await admin.api.post('/history.php',{form:{action:'restore_version',section:'commercial_offers',id:record.id,event_id:creation,side:'after',_revision:record.revision,csrf_token:admin.csrf},maxRedirects:0});expect(restore.status()).toBe(303);record=row(record.id);expect(Number(record.revision)).toBe(4);expect(JSON.parse(record.dokumenty)).toEqual(paths);
  const archive=await admin.api.post('/archive.php',{form:{action:'archive',section:'commercial_offers',id:record.id,_revision:record.revision,csrf_token:admin.csrf},maxRedirects:0});expect(archive.status()).toBe(303);record=row(record.id);expect(record.archived_at).toBeTruthy();
  expect((await admin.api.get('/commercial_offers/index.php?tema='+marker)).status()).toBe(200);expect(await (await admin.api.get('/commercial_offers/index.php?tema='+marker)).text()).not.toContain(`/commercial_offers/edit.php?id=${record.id}`);
  const archived=await admin.api.get('/commercial_offers/index.php?archived=1&tema='+marker);expect(await archived.text()).toContain(marker);
  expect((await admin.api.post('/archive.php',{form:{action:'restore',section:'commercial_offers',id:record.id,_revision:record.revision,csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(303);record=row(record.id);expect(Number(record.revision)).toBe(6);expect(record.archived_at).toBeNull();
  const events=db("SELECT revision,action,before_data,after_data FROM audit_events WHERE section='commercial_offers' AND record_id=? ORDER BY id",[record.id]).rows;expect(events.map(e=>Number(e.revision))).toEqual([1,2,3,4,5,6]);expect(events.map(e=>e.action)).toEqual(['create','update','update','restore_version','archive','restore']);
 }finally{cleanup(record,marker);await admin.api.dispose();await other.api.dispose();}
});
test('read/write/delete and readonly are enforced server-side; history and archives require native CSRF',async({playwright,request})=>{
 const admin=await session(playwright),actors=[];const marker='foundation_'+tag();let record;
 try{
  record=await draft(admin.api,admin.csrf,marker);const reader=await actor(requestFactory),writer=await actor(requestFactory,'Пользователь',1),deleter=await actor(requestFactory,'Пользователь',0,1),readonly=await actor(requestFactory,'Администратор',0,0,1);actors.push(reader,writer,deleter,readonly);
  expect((await reader.api.get('/commercial_offers/index.php')).status()).toBe(200);expect((await reader.api.get(`/commercial_offers/edit.php?id=${record.id}`)).status()).toBe(403);
  expect((await reader.api.post(`/commercial_offers/edit.php?id=${record.id}`,{form:{...fields(record),csrf_token:reader.csrf}})).status()).toBe(403);
  expect((await writer.api.post(`/commercial_offers/edit.php?id=${record.id}`,{form:{...fields(record,{primechanie:'Own synthetic update'}),csrf_token:writer.csrf},maxRedirects:0})).status()).toBe(303);record=row(record.id);
  const operation={action:'archive',section:'commercial_offers',id:record.id,_revision:record.revision};
  expect((await writer.api.post('/archive.php',{form:{...operation,csrf_token:writer.csrf},maxRedirects:0})).status()).toBe(403);
  expect((await admin.api.post('/archive.php',{form:operation,maxRedirects:0})).status()).toBe(403);expect((await admin.api.get('/archive.php')).status()).toBe(405);
  expect((await readonly.api.get('/settings.php')).status()).toBe(200);expect((await readonly.api.post('/settings.php',{form:{action:'update_platform',company_name:'MUST_NOT_SAVE',csrf_token:readonly.csrf},maxRedirects:0})).status()).toBe(403);
  expect((await readonly.api.post('/archive.php',{form:{...operation,csrf_token:readonly.csrf},maxRedirects:0})).status()).toBe(403);
  expect((await deleter.api.post('/archive.php',{form:{...operation,csrf_token:deleter.csrf},maxRedirects:0})).status()).toBe(303);record=row(record.id);
  expect((await deleter.api.post('/archive.php',{form:{...operation,action:'restore',_revision:record.revision,csrf_token:deleter.csrf},maxRedirects:0})).status()).toBe(303);record=row(record.id);
  expect((await reader.api.get(`/history.php?section=commercial_offers&id=${record.id}`)).status()).toBe(200);
  expect((await reader.api.get(`/history.php?section=users&id=${reader.id}`)).status()).toBe(403);
  expect((await admin.api.post('/history.php',{form:{action:'restore_version',section:'users',id:reader.id,event_id:1,_revision:1,csrf_token:admin.csrf},maxRedirects:0})).status()).toBe(403);
  expect((await admin.api.post('/history.php',{form:{action:'restore_version',section:'commercial_offers',id:record.id,event_id:1,_revision:record.revision},maxRedirects:0})).status()).toBe(403);
 }finally{cleanup(record,marker);for(const a of actors){await a.api.dispose();db('DELETE FROM users WHERE id=? AND username LIKE ?',[a.id,'qa_foundation_%']);}await admin.api.dispose();}
});
test('global demo mode blocks business, administrative and own-password writes without data changes',async({request})=>{
 const port=18119,base=`http://127.0.0.1:${port}`,child=spawn('php',['-S',`127.0.0.1:${port}`,'-t',root,'deploy/router.php'],{cwd:root,env:{...process.env,TENDERCRM_READ_ONLY_DEMO:'1',TENDERCRM_BASE_URL:base},stdio:'ignore',windowsHide:true});
 let api;
 try{api=await requestFactory.newContext({baseURL:base});
  let ready=false;for(let n=0;n<40;n++){try{if((await api.get('/login.php')).status()===200){ready=true;break;}}catch{}await new Promise(r=>setTimeout(r,100));}expect(ready).toBe(true);
  const first=await api.get('/login.php'),account=users().qa_admin;expect((await api.post('/login.php',{form:{login:account.username,password:account.password,csrf_token:token(await first.text())},maxRedirects:0})).status()).toBe(303);const home=await api.get('/index.php');expect(home.status()).toBe(200);const csrf=token(await home.text());
  const before=db('SELECT id,password,revision FROM users WHERE username=?',[account.username]).rows[0];
  for(const url of ['/commercial_offers/create.php','/settings.php','/profile.php','/archive.php'])expect((await api.post(url,{form:{csrf_token:csrf,action:'create_backup',tema_predlozheniya:'MUST_NOT_SAVE',_save_draft:'1'},maxRedirects:0})).status()).toBe(403);
  expect(db('SELECT id,password,revision FROM users WHERE username=?',[account.username]).rows[0]).toEqual(before);
 }finally{if(api)await api.dispose();child.kill();}
});
