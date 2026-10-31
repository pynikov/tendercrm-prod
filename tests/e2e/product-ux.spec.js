const {test,expect}=require('@playwright/test');
const {loginPage,db,session,users,token}=require('./helpers');
const {create,payload}=require('./fixtures');
const modules={tenders:'obekt_zakupki',customers:'polnoe_naimenovanie',executors:'fio_ispolnitelya',responsible_persons:'fio_otvetstvennogo',contracts:'predmet_dogovora',bank_guarantees:'bank_garant',commercial_offers:'tema_predlozheniya'};
const created=[];
test.describe.serial('Business UX contract',()=>{
 test.afterAll(()=>{for(const [section,id]of [...created].reverse()){db('DELETE FROM audit_events WHERE section=? AND record_id=?',[section,id]);db(`DELETE FROM ${section} WHERE id=?`,[id]);}});
 for(const [section,identity]of Object.entries(modules))test(`${section}: native minimal draft, full read card and safe return`,async({page})=>{
  page.setDefaultTimeout(10000);await page.setViewportSize({width:390,height:900});await loginPage(page);
  const back=`/${section}/index.php?per_page=10&page=1&state=draft`;
  const r=await page.goto(`/${section}/create.php?return_to=${encodeURIComponent(back)}`);expect(r.status()).toBe(200);
  await expect(page.locator('input[name=return_to]')).toHaveValue(new RegExp(`${section}/index.php.*per_page=10`));
  const name='UI draft '+section+' '+Date.now();await page.locator(`[name=${identity}]`).fill(name);
  const saved=page.waitForResponse(response=>response.url().includes(`/${section}/create.php`)&&response.request().method()==='POST');
  await page.getByRole('button',{name:'Сохранить черновик',exact:true}).click();const response=await saved;expect(response.status()).toBe(303);
  await expect(page).toHaveURL(new RegExp(`${section}/index.php.*per_page=10`));
  const record=db(`SELECT * FROM ${section} WHERE ${identity}=?`,[name]).rows[0];expect(record).toBeTruthy();created.push([section,record.id]);expect(record.record_state).toBe('draft');
  for(const route of ['card','card_print']){const view=await page.goto(`/${section}/${route}.php?id=${record.id}&return_to=${encodeURIComponent(back)}`);expect(view.status()).toBe(200);await expect(page.locator('h1')).toContainText('№'+record.id);await expect(page.locator('body')).toContainText(name);expect(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1)).toBe(true);}
  await page.goto(`/${section}/edit.php?id=${record.id}&return_to=${encodeURIComponent(back)}`);await expect(page.locator('[name=_revision]')).toHaveValue(String(record.revision));
  await page.locator(`[name=${identity}]`).fill(name+' unsaved');let warned=false;page.once('dialog',async d=>{warned=true;await d.dismiss();});await page.locator('.back-link').click({noWaitAfter:true});await expect.poll(()=>warned).toBe(true);await expect(page.locator(`[name=${identity}]`)).toHaveValue(name+' unsaved');
 });
 test('empty results recover with visible reset and invalid cards retain HTTP semantics',async({page})=>{await loginPage(page);const response=await page.goto('/contracts/index.php?filter_number=not-a-real-contract-ui');expect(response.status()).toBe(200);await expect(page.locator('.empty-state')).toContainText('ничего не найдено');await expect(page.locator('.empty-state a')).toContainText('Сбросить');for(const [url,status]of [['/tenders/card.php',400],['/contracts/card.php?id=2147483647',404]]){const r=await page.goto(url);expect(r.status()).toBe(status);await expect(page.locator('main h1')).toBeVisible();await expect(page.locator('main a').first()).toBeVisible();}});
 test('archive is revision-aware, records remain readable and restore uses same ID',async({playwright})=>{const {api,csrf}=await session(playwright);const [section,id]=created.find(([s])=>s==='contracts');const row=db('SELECT * FROM contracts WHERE id=?',[id]).rows[0];let response=await api.post('/contracts/delete.php',{form:{id:String(id),_revision:String(row.revision),csrf_token:csrf},maxRedirects:0});expect(response.status()).toBe(303);const archived=db('SELECT * FROM contracts WHERE id=?',[id]).rows[0];expect(archived.archived_at).toBeTruthy();expect((await api.get('/contracts/card.php?id='+id)).status()).toBe(200);response=await api.post('/archive.php',{form:{section,id:String(id),action:'restore',_revision:String(archived.revision),csrf_token:csrf},maxRedirects:0});expect(response.status()).toBe(303);expect(db('SELECT archived_at FROM contracts WHERE id=?',[id]).rows[0].archived_at).toBeNull();await api.dispose();});
});

async function draftFixture(admin,section,values,records){
 const response=await admin.api.post('/'+section+'/create.php',{form:{csrf_token:admin.csrf,record_state:'draft',...values},maxRedirects:0});expect(response.status(),response.status()===303?'':await response.text()).toBe(303);
 const identity=modules[section],row=db(`SELECT * FROM ${section} WHERE ${identity}=? ORDER BY id DESC LIMIT 1`,[values[identity]]).rows[0];expect(row).toBeTruthy();records.push([section,row.id]);return row;
}
function cleanupRecords(records){for(const [section,id]of [...records].reverse()){db('DELETE FROM audit_events WHERE section=? AND record_id=?',[section,id]);db(`DELETE FROM ${section} WHERE id=?`,[id]);}}

test('a stale native editor retains the draft and never overwrites a concurrent update',async({page,playwright})=>{
 const admin=await session(playwright),records=[],label='UI conflict '+Date.now();
 try{const row=await draftFixture(admin,'customers',{polnoe_naimenovanie:label},records);await loginPage(page);await page.goto('/customers/edit.php?id='+row.id);await page.locator('[name=polnoe_naimenovanie]').fill(label+' my draft');
  const update=await admin.api.post('/customers/edit.php?id='+row.id,{form:{csrf_token:admin.csrf,_revision:String(row.revision),record_state:'draft',polnoe_naimenovanie:label+' other editor'},maxRedirects:0});expect(update.status()).toBe(303);
  const rejected=page.waitForResponse(r=>r.url().includes('/customers/edit.php')&&r.request().method()==='POST');await page.getByRole('button',{name:'Сохранить черновик',exact:true}).click();expect((await rejected).status()).toBe(409);
  await expect(page.locator('.form-errors')).toContainText('другим сотрудником');await expect(page.locator('[name=polnoe_naimenovanie]')).toHaveValue(label+' my draft');expect(db('SELECT polnoe_naimenovanie FROM customers WHERE id=?',[row.id]).rows[0].polnoe_naimenovanie).toBe(label+' other editor');
  let warned=false;page.once('dialog',async d=>{warned=true;await d.dismiss();});await page.locator('.back-link').click({noWaitAfter:true});await expect.poll(()=>warned).toBe(true);
 }finally{cleanupRecords(records);await admin.api.dispose();}
});

test('contact transfer is explicit, cancellable, searchable and keeps the same record ID',async({page,playwright})=>{
 const admin=await session(playwright),records=[],label='UI transfer '+Date.now();
 try{const first=await draftFixture(admin,'customers',{polnoe_naimenovanie:label+' A'},records),second=await draftFixture(admin,'customers',{polnoe_naimenovanie:label+' B'},records),contact=await draftFixture(admin,'responsible_persons',{fio_otvetstvennogo:label,customer_id:String(first.id)},records);
  await loginPage(page);await page.goto('/responsible_persons/edit.php?id='+contact.id);await expect(page.locator('select[name=customer_id]')).toBeDisabled();await page.locator('[data-contact-transfer]').check();await page.locator('select[name=customer_id]').selectOption(String(second.id));
  let posts=0;page.on('request',r=>{if(r.method()==='POST'&&r.url().includes('/responsible_persons/edit.php'))posts++;});page.once('dialog',d=>d.dismiss());await page.getByRole('button',{name:'Сохранить черновик',exact:true}).click();expect(posts).toBe(0);expect(db('SELECT customer_id FROM responsible_persons WHERE id=?',[contact.id]).rows[0].customer_id).toBe(first.id);
  page.once('dialog',d=>d.accept());const saved=page.waitForResponse(r=>r.request().method()==='POST'&&r.url().includes('/responsible_persons/edit.php'));await page.getByRole('button',{name:'Сохранить черновик',exact:true}).click();expect((await saved).status()).toBe(303);
  const changed=db('SELECT id,customer_id,revision FROM responsible_persons WHERE id=?',[contact.id]).rows[0];expect(changed.id).toBe(contact.id);expect(changed.customer_id).toBe(second.id);expect(Number(changed.revision)).toBe(Number(contact.revision)+1);expect(db("SELECT action FROM audit_events WHERE section='responsible_persons' AND record_id=? ORDER BY id DESC LIMIT 1",[contact.id]).rows[0].action).toBe('transfer');
  await page.goto('/responsible_persons/index.php?search='+encodeURIComponent(label)+'&customer_id='+second.id);await expect(page.locator('table tbody')).toContainText(label+' B');await expect(page.locator('table tbody')).toContainText(label);expect(await page.locator('table tbody tr').count()).toBe(1);
 }finally{cleanupRecords(records);await admin.api.dispose();}
});

test('historical inactive dictionary selection remains truthful and cannot create a new relation',async({page,playwright})=>{
 const admin=await session(playwright),records=[],name='UI historical '+Date.now();let dictionary;
 try{dictionary=db('INSERT INTO dict_tip_zakupki (name,is_active,sort_order) VALUES (?,1,999)',[name]).lastId;const tender=await draftFixture(admin,'tenders',{obekt_zakupki:name,tip_zakupki:name},records);db('UPDATE dict_tip_zakupki SET is_active=0 WHERE id=?',[dictionary]);
  await loginPage(page);await page.goto('/tenders/index.php?filter_tip='+encodeURIComponent(name));await page.locator('.filter-toggle').click();const choice=page.locator('select[name=filter_tip]');await expect(choice).toHaveValue(name);await expect(choice.locator('option:checked')).toContainText('историческое');
  await page.goto('/tenders/create.php');expect(await page.locator('select[name=tip_zakupki] option').allTextContents()).not.toContain(name);
  await page.goto('/tenders/edit.php?id='+tender.id);await expect(page.locator('select[name=tip_zakupki]')).toHaveValue(name);const saved=page.waitForResponse(r=>r.url().includes('/tenders/edit.php')&&r.request().method()==='POST');await page.getByRole('button',{name:'Сохранить черновик',exact:true}).click();expect((await saved).status()).toBe(303);expect(db('SELECT tip_zakupki FROM tenders WHERE id=?',[tender.id]).rows[0].tip_zakupki).toBe(name);
 }finally{cleanupRecords(records);if(dictionary)db('DELETE FROM dict_tip_zakupki WHERE id=?',[dictionary]);await admin.api.dispose();}
});

test('a readonly account sees business data without mutation controls',async({page,playwright})=>{
 const admin=await session(playwright),records=[],username='ui_ro_'+Date.now();let userId;
 try{const customer=await draftFixture(admin,'customers',{polnoe_naimenovanie:'UI readonly '+Date.now()},records);userId=db("INSERT INTO users(username,password,role,is_active,is_read_only,access_customers,access_customers_write,access_customers_delete) SELECT ?,password,'Пользователь',1,1,1,1,1 FROM users WHERE username=?",[username,users().qa_admin.username]).lastId;
  await page.goto('/login.php');await page.locator('#login').fill(username);await page.locator('#password').fill(users().qa_admin.password);await page.getByRole('button',{name:'Войти в систему'}).click();await page.waitForURL('**/index.php');
  await page.goto('/customers/index.php');await expect(page.locator('a[href*="/customers/create.php"]')).toHaveCount(0);await expect(page.locator('a[href*="/customers/edit.php"]')).toHaveCount(0);await expect(page.locator('form[action*="/customers/delete.php"]')).toHaveCount(0);
  await page.goto('/customers/card.php?id='+customer.id);await expect(page.locator('h1')).toContainText('Заказчик');await expect(page.locator('a[href*="/customers/edit.php"]')).toHaveCount(0);expect((await page.goto('/customers/edit.php?id='+customer.id)).status()).toBe(403);
 }finally{if(userId){db('DELETE FROM audit_events WHERE section=? AND record_id=?',['users',userId]);db('DELETE FROM users WHERE id=?',[userId]);}cleanupRecords(records);await admin.api.dispose();}
});

test('large decimal money keeps every digit and NULL never becomes zero in list/card/print',async({page,playwright})=>{
 const admin=await session(playwright),records=[],label='UI exact money '+Date.now();
 try{const contract=await draftFixture(admin,'contracts',{predmet_dogovora:label,stoimost_dogovora:'9007199254740991.99'},records);expect(contract.stoimost_dogovora).toBe('9007199254740991.99');await loginPage(page);
  for(const url of ['/contracts/index.php?filter_predmet='+encodeURIComponent(label),'/contracts/card.php?id='+contract.id,'/contracts/card_print.php?id='+contract.id]){expect((await page.goto(url)).status()).toBe(200);await expect(page.locator('body')).toContainText('9 007 199 254 740 991,99 ₽');}
  await page.goto('/contracts/edit.php?id='+contract.id);await expect(page.locator('[name=stoimost_dogovora]')).toHaveValue('9007199254740991.99');
  const empty=await draftFixture(admin,'contracts',{predmet_dogovora:label+' unknown'},records);await page.goto('/contracts/card.php?id='+empty.id);await expect(page.locator('[data-field=stoimost_dogovora]')).toContainText('Не указано');
 }finally{cleanupRecords(records);await admin.api.dispose();}
});

test('customer contact lists preserve delimiter-shaped names beyond the GROUP_CONCAT limit',async({page,playwright})=>{
 const admin=await session(playwright),records=[],name='UI contact batch '+Date.now(),names=[];
 try{const customer=await draftFixture(admin,'customers',{polnoe_naimenovanie:name},records);for(let i=0;i<12;i++){const person=`${name} ${i} :: ${'ДлиннаяФамилия'.repeat(10)} || Отдел`;names.push(person);await draftFixture(admin,'responsible_persons',{fio_otvetstvennogo:person,customer_id:String(customer.id)},records);}expect(Buffer.byteLength(names.join(''))).toBeGreaterThan(1024);
  await loginPage(page);await page.goto('/customers/index.php?filter_name='+encodeURIComponent(name));const links=page.locator('td[data-label="Ответственные лица"] a');expect(await links.allTextContents()).toEqual(names);for(let i=0;i<names.length;i++)await expect(links.nth(i)).toHaveAttribute('href',new RegExp('/responsible_persons/card.php\\?id='+records[i+1][1]+'&'));
 }finally{cleanupRecords(records);await admin.api.dispose();}
});

test('native guarantee form derives the customer from a standalone contract and toggles tender requirements truthfully',async({page,playwright})=>{
 const admin=await session(playwright),records=[];const marker='UI contract guarantee '+Date.now();
 try{const customer=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',customer.id]);const contract=await create(admin.api,admin.csrf,'contracts',payload('contracts',{customer:customer.id}));records.push(['contracts',contract.id]);await loginPage(page);await page.goto('/bank_guarantees/create.php');
  await page.locator('[name=contract_id]').selectOption(String(contract.id));await expect(page.locator('#customer_id')).toHaveValue(String(customer.id));await expect(page.locator('#customer-input')).toHaveValue(new RegExp(customer.polnoe_naimenovanie));
  await page.locator('[name=guarantee_type]').selectOption('performance');await expect(page.locator('#tender-input')).not.toHaveAttribute('required','');await page.locator('[name=guarantee_type]').selectOption('application');await expect(page.locator('#tender-input')).toHaveAttribute('required','');await page.locator('[name=guarantee_type]').selectOption('performance');
  for(const [name,value]of Object.entries({reestr_nomer:marker,bank_garant:'Синтетический банк',razmer_garantii:'1000',stoimost_garantii:'10',data_vidachi:'2026-11-01',srok_okonchaniya:'2027-11-01'}))await page.locator('[name='+name+']').fill(value);
  expect(await page.locator('#myForm').evaluate(form=>form.checkValidity())).toBe(true);const saved=page.waitForResponse(r=>r.request().method()==='POST'&&r.url().includes('/bank_guarantees/create.php'));await page.locator('#myForm button[type=submit]:not([name=_save_draft])').click();expect((await saved).status()).toBe(303);
  const guarantee=db('SELECT * FROM bank_guarantees WHERE reestr_nomer=?',[marker]).rows[0];records.push(['bank_guarantees',guarantee.id]);expect(guarantee.contract_id).toBe(contract.id);expect(guarantee.tender_id).toBeNull();expect(guarantee.customer_id).toBe(customer.id);expect(guarantee.record_state).toBe('active');
 }finally{cleanupRecords(records);await admin.api.dispose();}
});

test('identifier and account conditions stay correct after unrelated form changes',async({page})=>{
 await loginPage(page);await page.goto('/customers/create.php');await page.locator('[name=identifier_mode]').selectOption('unknown');await page.locator('[name=telefon]').fill('+79990000000');await page.locator('[name=telefon]').blur();for(const name of ['inn','ogrn']){await expect(page.locator('[name='+name+']')).toBeDisabled();expect(await page.locator('[name='+name+']').evaluate(field=>field.required)).toBe(false);}
 await page.locator('[name=identifier_mode]').selectOption('ru');for(const name of ['inn','ogrn']){await expect(page.locator('[name='+name+']')).toBeEnabled();expect(await page.locator('[name='+name+']').evaluate(field=>field.required)).toBe(true);}
 page.once('dialog',d=>d.accept());await page.goto('/executors/create.php');const grant=page.locator('[data-account-grant]');await expect(page.locator('[name=account_username]')).toBeDisabled();await grant.check();await page.locator('[name=telefon]').fill('+79990000000');await page.locator('[name=telefon]').blur();for(const name of ['account_username','account_password','account_password_confirm']){await expect(page.locator('[name='+name+']')).toBeEnabled();expect(await page.locator('[name='+name+']').evaluate(field=>field.required)).toBe(true);}
});
