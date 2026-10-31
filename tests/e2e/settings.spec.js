const {test,expect}=require('@playwright/test');const {execFileSync}=require('child_process');const path=require('path');const fs=require('fs');const {session,db}=require('./helpers');
const {create,payload,purgeFixtures}=require('./fixtures');
test.describe('Settings, dictionaries and recovery',()=>{
 test('settings validate scalar values and theme changes use PRG',async({playwright})=>{
  const {api,csrf}=await session(playwright);const before=db("SELECT value FROM app_settings WHERE `key`='company_name'").rows[0].value;
  try{const r=await api.post('/settings.php',{form:{action:'update_platform',company_name:'QA обновленная компания',csrf_token:csrf},maxRedirects:0});expect(r.status()).toBe(303);expect(db("SELECT value FROM app_settings WHERE `key`='company_name'").rows[0].value).toBe('QA обновленная компания');
   for(const theme of ['minimal','default']){expect((await api.post('/settings.php',{form:{action:'change_theme',theme_name:theme,csrf_token:csrf},maxRedirects:0})).status()).toBe(303);expect(db("SELECT value FROM app_settings WHERE `key`='active_theme'").rows[0].value).toBe(theme);}
   await api.post('/settings.php',{form:{action:'change_theme',theme_name:'../../etc',csrf_token:csrf},maxRedirects:0});expect(db("SELECT value FROM app_settings WHERE `key`='active_theme'").rows[0].value).toBe('default');
   await api.post('/settings.php',{form:{action:'update_platform','company_name[]':'bad',csrf_token:csrf},maxRedirects:0});expect(db("SELECT value FROM app_settings WHERE `key`='company_name'").rows[0].value).toBe('QA обновленная компания');
  }finally{db("UPDATE app_settings SET value=? WHERE `key`='company_name'",[before]);await api.dispose();}
 });
 test('dictionary add, update, toggle, delete and invalid/missing rows',async({playwright})=>{
  const {api,csrf}=await session(playwright);const name='QA_DICT_'+Date.now();const headers={'X-CSRF-Token':csrf};let id;
  try{let r=await api.post('/settings/dict_handler.php',{data:{action:'add',table:'trade_platforms',name},headers});expect(r.status()).toBe(200);expect((await r.json()).success).toBe(true);id=db('SELECT id FROM trade_platforms WHERE name=?',[name]).rows[0].id;
   r=await api.post('/settings/dict_handler.php',{data:{action:'update',table:'trade_platforms',id,name:name+'_EDIT',sort_order:4},headers});expect(r.status()).toBe(200);
   r=await api.post('/settings/dict_handler.php',{data:{action:'toggle',table:'trade_platforms',id,is_active:0},headers});expect(r.status()).toBe(200);expect(db('SELECT is_active FROM trade_platforms WHERE id=?',[id]).rows[0].is_active).toBe(0);
   expect((await api.post('/settings/dict_handler.php',{data:{action:'update',table:'users',id,name:'x'},headers})).status()).toBe(400);
   expect((await api.post('/settings/dict_handler.php',{data:{action:'update',table:'trade_platforms',id:99999999,name:'Missing'},headers})).status()).toBe(404);
   expect((await api.post('/settings/dict_handler.php',{data:{action:'delete',table:'trade_platforms',id},headers})).status()).toBe(200);expect(db('SELECT COUNT(*) n FROM trade_platforms WHERE id=?',[id]).rows[0].n).toBe(0);
  }finally{if(id)db('DELETE FROM trade_platforms WHERE id=?',[id]);await api.dispose();}
 });
 test('integrity snapshots can be created, verified, replaced and deleted',async({playwright})=>{
  const {api,csrf}=await session(playwright);for(const action of ['create_snapshot','verify_snapshot','create_snapshot','delete_snapshot']){const r=await api.post('/settings.php',{form:{action,csrf_token:csrf},maxRedirects:0});expect(r.status()).toBe(303);const page=await api.get('/settings.php?tab=backup');expect(page.status()).toBe(200);expect(await page.text()).not.toContain('Не удалось выполнить операцию');}await api.dispose();
 });
 test('SQL backup can be downloaded, restored into a separate QA database, then deleted',async({playwright})=>{
  test.setTimeout(180000);const {api,csrf}=await session(playwright);
  const fixture=await create(api,csrf,'customers',{...payload('customers'),primechanie:'QA backup ;\n Unicode 😀 Русский, quote \' and backslash \\ and "double"'});
  const r=await api.post('/settings.php',{form:{action:'create_backup',csrf_token:csrf},maxRedirects:0});expect(r.status()).toBe(303);
  const page=await api.get('/settings.php?tab=backup');const html=await page.text();expect(html).not.toContain('Не удалось выполнить операцию');const names=[...html.matchAll(/backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.sql/g)].map(m=>m[0]).sort().reverse();expect(names.length).toBeGreaterThan(0);const name=names[0];
  try{const download=await api.get('/download_backup.php?file='+name);expect(download.status()).toBe(200);expect(download.headers()['content-disposition']).toContain('attachment');const sql=await download.text();expect(sql).toContain('-- TenderCRM consistent SQL backup');
   const result=JSON.parse(execFileSync('php',[path.join(__dirname,'../restore.php')],{input:JSON.stringify({sql}),encoding:'utf8',timeout:120000,cwd:path.join(__dirname,'../..')}));expect(result.restored).toBe(true);expect(result.tables).toBe(16);expect(result.contents_match).toBe(true);
  }finally{await api.post('/settings.php',{form:{action:'delete_backup',filename:name,csrf_token:csrf},maxRedirects:0});purgeFixtures([['customers',fixture.id]]);await api.dispose();}
 });
});
