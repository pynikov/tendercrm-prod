const {test,expect}=require('@playwright/test');
const {session,token,users,db}=require('./helpers');
const modules=['customers','executors','responsible_persons','tenders','contracts','bank_guarantees','commercial_offers'];
test('anonymous requests cannot reach records, searches or mutations',async({request})=>{
 const routes=['/index.php','/users/add.php','/users/edit.php?id=1','/settings.php','/download_backup.php?file=backup_2026-01-01_00-00-00.sql','/download.php?file=contracts/dogovora/no.pdf',...modules.flatMap(m=>[`/${m}/index.php`,`/${m}/create.php`,`/${m}/edit.php?id=1`,`/${m}/delete.php?id=1`]),'/tenders/card_print.php?id=1','/customers/card_print.php?id=1','/executors/card_print.php?id=1','/responsible_persons/card_print.php?id=1','/contracts/customer_search.php?q=test','/bank_guarantees/customer_search.php?q=test','/commercial_offers/customer_search.php?q=test'];
 for(const route of routes){const r=await request.get(route,{maxRedirects:0});expect([303,401,403]).toContain(r.status());if(r.status()===303){const target=new URL(r.headers().location,r.url());expect(target.origin).toBe(new URL(r.url()).origin);expect(target.pathname+target.search+target.hash).toBe('/');}}
});
test('all state changes reject GET and missing/incorrect CSRF',async({playwright})=>{
 const {api,csrf}=await session(playwright);
 for(const route of [...modules.map(m=>`/${m}/delete.php?id=999999`),'/users/toggle.php?id=999999','/users/delete.php?id=999999','/logout.php']){
  expect((await api.get(route,{maxRedirects:0})).status()).toBe(405);
  expect((await api.post(route,{form:{id:'999999'},maxRedirects:0})).status()).toBe(403);
 }
 expect((await api.post('/customers/create.php',{form:{csrf_token:'wrong'},maxRedirects:0})).status()).toBe(403);
 expect((await api.delete('/customers/index.php')).status()).toBe(405);await api.dispose();
});
test('no-rights user cannot bypass module or administration permissions',async({playwright})=>{
 const {api,csrf}=await session(playwright,'qa_none');
 for(const route of ['/users/add.php','/users/edit.php?id=1','/settings.php',...modules.flatMap(m=>[`/${m}/index.php`,`/${m}/create.php`,`/${m}/edit.php?id=1`]),'/tenders/card_print.php?id=1','/contracts/customer_search.php?q=test'])expect((await api.get(route,{maxRedirects:0})).status()).toBe(403);
 expect((await api.post('/users/add.php',{form:{csrf_token:csrf,role:'Администратор',username:'escalation_test',password:'Some-long-test-password',password_confirm:'Some-long-test-password'},maxRedirects:0})).status()).toBe(403);
 expect(db('SELECT COUNT(*) c FROM users WHERE username=?',['escalation_test']).rows[0].c).toBe(0);await api.dispose();
});
test('manager sees modules but cannot administer users',async({playwright})=>{
 const {api}=await session(playwright,'qa_manager');for(const m of modules)expect((await api.get(`/${m}/index.php`)).status()).toBe(200);expect((await api.get('/settings.php')).status()).toBe(403);await api.dispose();
});
test('permission revocation and account deactivation affect an existing session',async({playwright})=>{
 const id=db('SELECT id FROM users WHERE username=?',['qa_tenders']).rows[0].id;
 const {api}=await session(playwright,'qa_tenders');expect((await api.get('/tenders/index.php')).status()).toBe(200);
 try{db('UPDATE users SET access_tenders=0 WHERE id=?',[id]);expect((await api.get('/tenders/index.php',{maxRedirects:0})).status()).toBe(403);db('UPDATE users SET is_active=0 WHERE id=?',[id]);expect((await api.get('/index.php',{maxRedirects:0})).status()).toBe(303);}finally{db('UPDATE users SET access_tenders=1,is_active=1 WHERE id=?',[id]);await api.dispose();}
});
test('inactive account cannot authenticate',async({request})=>{
 const r=await request.get('/');const a=users().qa_inactive;const res=await request.post('/',{form:{login:a.username,password:a.password,csrf_token:token(await r.text())},maxRedirects:0});expect(res.status()).not.toBe(303);expect(res.headers()['set-cookie']||'').not.toContain('password');
});
test('config, diagnostics and private paths are unavailable as application pages',async({playwright})=>{
 const {api}=await session(playwright);for(const p of ['/config.php','/customers/config.php','/setup.php','/app/bootstrap.php'])expect((await api.get(p,{maxRedirects:0})).status()).toBe(404);await api.dispose();
});
