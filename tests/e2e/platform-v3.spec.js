const {test,expect}=require('@playwright/test');
const crypto=require('node:crypto');
const {session,db,token,loginPage}=require('./helpers');
const {create,payload,baseline,purgeFixtures}=require('./fixtures');

test('health is read-only, generic, supports HEAD and never creates a session',async({playwright})=>{
 const api=await playwright.request.newContext({baseURL:process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107'});
 try{const health=await api.get('/health.php');expect(health.status()).toBe(200);expect(await health.json()).toEqual({status:'ok'});expect(health.headers()['set-cookie']).toBeUndefined();const head=await api.head('/health.php');expect(head.status()).toBe(200);expect((await head.body()).length).toBe(0);const post=await api.post('/health.php',{form:{test:'ignored'}});expect(post.status()).toBe(405);expect(post.headers().allow).toContain('GET');}finally{await api.dispose();}
});

test('history filters preserve page size and readonly diagnostic scans never enable cleanup',async({page})=>{
 await loginPage(page,'qa_readonly_admin');await page.goto('/settings.php?tab=history&per_page=10');await page.locator('#audit-actor').fill('qa');await page.getByRole('button',{name:'Показать',exact:true}).click();expect(new URL(page.url()).searchParams.get('per_page')).toBe('10');await expect(page.locator('.per-page-select').first()).toHaveValue('10');
 let posts=0;page.on('request',r=>{if(r.method()==='POST'&&new URL(r.url()).pathname==='/settings/clean_orphaned_files.php')posts++;});
 await page.route('**/settings/check_orphaned_files.php',r=>r.fulfill({json:{success:true,orphanedFiles:['contracts/dogovora/synthetic-readonly-probe.pdf']}}));
 await page.goto('/settings.php?tab=permissions');await page.locator('.btn-check-attachments').click();await expect(page.locator('#orphanedFilesResult')).toContainText('Найдено неиспользуемых файлов: 1');await expect(page.locator('#cleanBtn')).toBeDisabled();await page.evaluate(()=>cleanOrphanedFiles());expect(posts).toBe(0);
});

test('dashboard deadlines and chart links use exactly the same date ranges as lists',async({page,playwright})=>{
 const admin=await session(playwright),records=[];
 try{
  const refs=await baseline(admin.api,admin.csrf);records.push(['customers',refs.customer],['executors',refs.employee],['tenders',refs.tender]);
  const date=db('SELECT DATE_ADD(CURRENT_DATE(),INTERVAL 1 DAY) d').rows[0].d;
  const contractData={...payload('contracts',refs),data_nachala:date,data_okonchaniya:date};const contract=await create(admin.api,admin.csrf,'contracts',contractData);records.push(['contracts',contract.id]);
  const credentials=require('../.qa-users.json').qa_admin;await page.goto('/');await page.locator('#login').fill(credentials.username);await page.locator('#password').fill(credentials.password);await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
  await expect(page.getByRole('heading',{name:'Ближайшие сроки'})).toBeVisible();
  const cards=page.locator('.deadline-card');expect(await cards.count()).toBe(3);
  const contractGroup=cards.filter({has:page.getByRole('heading',{name:'Сроки договоров'})});await expect(contractGroup.locator('a[href*="/contracts/card.php?id='+contract.id+'"]')).toHaveCount(1);
  const link=contractGroup.locator('.deadline-count a');await link.click();expect(page.url()).toContain('date_field=data_okonchaniya');await expect(page.locator('.contracts-table tbody')).toContainText(contractData.nomer_dogovora);
  await page.goto('/index.php');const charts=page.locator('.dashboard-chart');expect(await charts.count()).toBe(6);expect(await page.locator('a.monthly-bar').count()).toBe(72);await expect(page.locator('.chart-scale-note').first()).toContainText('собственный масштаб');
  for(const chart of await charts.all()){const sum=(await chart.locator('.monthly-bar-value').allTextContents()).reduce((s,n)=>s+Number(n),0);expect(await chart.locator('.dashboard-chart-summary').textContent()).toContain('Записей за выбранный год: '+sum);}
  const month=page.locator('a.monthly-bar').first();const href=await month.getAttribute('href');await month.click();expect(page.url()).toContain('date_from=');expect(page.url()).toContain('date_to=');expect(new URL(page.url()).searchParams.get('date_field')).toBe(new URL(href).searchParams.get('date_field'));
 }finally{purgeFixtures(records);await admin.api.dispose();}
});

test('terminal dictionary semantics are editable, stable and journalled',async({playwright})=>{
 const admin=await session(playwright),name='QA_terminal_'+crypto.randomBytes(6).toString('hex');let id;
 try{let result=await admin.api.post('/settings/dict_handler.php',{headers:{'X-CSRF-Token':admin.csrf},data:{action:'add',table:'dict_rezultat',name,is_terminal:1}});expect(result.status()).toBe(200);id=(await result.json()).id;const before=db('SELECT * FROM dict_rezultat WHERE id=?',[id]).rows[0];expect(Number(before.is_terminal)).toBe(1);expect(before.semantic_code).toBeTruthy();result=await admin.api.post('/settings/dict_handler.php',{headers:{'X-CSRF-Token':admin.csrf},data:{action:'update',table:'dict_rezultat',id,name:name+'_new',sort_order:9,is_terminal:0}});expect(result.status()).toBe(200);const after=db('SELECT * FROM dict_rezultat WHERE id=?',[id]).rows[0];expect(Number(after.is_terminal)).toBe(0);expect(after.semantic_code).toBe(before.semantic_code);expect(Number(db("SELECT COUNT(*) n FROM audit_events WHERE section='settings' AND action='dictionary_update'").rows[0].n)).toBeGreaterThan(0);result=await admin.api.post('/settings/dict_handler.php',{headers:{'X-CSRF-Token':admin.csrf},data:{action:'update',table:'dict_rezultat',id,name:name+'_new',is_terminal:2}});expect(result.status()).toBe(422);expect(db('SELECT * FROM dict_rezultat WHERE id=?',[id]).rows[0]).toEqual(after);}finally{if(id)db('DELETE FROM dict_rezultat WHERE id=?',[id]);await admin.api.dispose();}
});

test('read-only administrator can browse and filter settings but all mutations are disabled',async({page,playwright})=>{
 const admin=await session(playwright),username='qa_observer_'+crypto.randomBytes(6).toString('hex'),password=crypto.randomBytes(20).toString('hex');let id;
 try{const add=await admin.api.post('/users/add.php',{form:{username,password,password_confirm:password,role:'Администратор',is_read_only:'1',csrf_token:admin.csrf},maxRedirects:0});expect(add.status()).toBe(303);id=Number(db('SELECT id FROM users WHERE username=?',[username]).rows[0].id);await page.goto('/');await page.locator('#login').fill(username);await page.locator('#password').fill(password);await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);await page.goto('/settings.php?tab=platform');await expect(page.locator('.read-only-notice')).toContainText('Только чтение');await expect(page.locator('input[name=company_name]')).toBeDisabled();await page.goto('/settings.php?tab=history');await expect(page.locator('#audit-section')).toBeEnabled();await page.locator('#audit-section').selectOption('users');await page.getByRole('button',{name:'Показать',exact:true}).click();expect(page.url()).toContain('section=users');const csrf=await page.locator('meta[name=csrf-token]').getAttribute('content');const reject=await page.request.post('/settings.php',{form:{action:'update_platform',company_name:'MUST_NOT_CHANGE',csrf_token:csrf},maxRedirects:0});expect(reject.status()).toBe(403);}finally{if(id)db('DELETE FROM users WHERE id=?',[id]);await admin.api.dispose();}
});

test('settings discard confirmation happens before logout POST',async({page})=>{
 const user=require('../.qa-users.json').qa_admin;await page.goto('/');await page.locator('#login').fill(user.username);await page.locator('#password').fill(user.password);await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);await page.goto('/settings.php?tab=platform');await page.locator('input[name=company_name]').fill('Unsaved settings draft');let posts=0;page.on('request',r=>{if(r.method()==='POST'&&new URL(r.url()).pathname==='/logout.php')posts++;});page.once('dialog',d=>d.dismiss());await page.locator('.nav-logout').click();expect(posts).toBe(0);expect(page.url()).toContain('tab=platform');await expect(page.locator('input[name=company_name]')).toHaveValue('Unsaved settings draft');page.once('dialog',d=>d.accept());await Promise.all([page.waitForURL(url=>url.pathname==='/'&&url.search===''&&url.hash===''),page.locator('.nav-logout').click()]);expect(posts).toBe(1);
});
