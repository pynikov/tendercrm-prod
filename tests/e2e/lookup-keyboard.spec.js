const {test,expect}=require('@playwright/test');
const AxeBuilder=require('@axe-core/playwright').default;
const fs=require('fs');const path=require('path');
const {loginPage,session,db}=require('./helpers');
const refs=()=>JSON.parse(fs.readFileSync(path.join(__dirname,'../.qa-records.json'),'utf8'));

test('contract customer lookup: arrows/Enter, Escape, delayed fresh results and Tab preserve selection semantics',async({page})=>{
 const customer=db('SELECT id,inn FROM customers WHERE id=?',[refs().customer]).rows[0];
 const errors=[];page.on('pageerror',error=>errors.push(error.message));
 await page.setViewportSize({width:390,height:900});await loginPage(page);await page.goto('/contracts/create.php');
 const input=page.locator('#customer_search'),list=page.locator('#search-suggestions'),hidden=page.locator('#customer_id');
 await expect(input).toHaveAttribute('role','combobox');await expect(input).toHaveAttribute('aria-controls','search-suggestions');
 await input.fill(customer.inn);await expect(list.getByRole('option')).toHaveCount(1);await expect(input).toHaveAttribute('aria-expanded','true');
 await input.press('ArrowDown');const option=list.getByRole('option').first();
 await expect(option).toHaveAttribute('aria-selected','true');await expect(input).toHaveAttribute('aria-activedescendant',await option.getAttribute('id'));
 await input.press('Escape');await expect(list).toBeHidden();await expect(hidden).toHaveValue('');
 await input.press('ArrowUp');await expect(list).toBeVisible();await input.press('Enter');
 await expect(hidden).toHaveValue(String(customer.id));await expect(input).toHaveAttribute('aria-expanded','false');
 let release=()=>{};
 try{
  const gate=new Promise(resolve=>{release=resolve;});
  await page.route('**/contracts/customer_search.php?query=*',async route=>{const response=await route.fetch();await gate;await route.fulfill({response});});
  await input.fill(customer.inn);await expect(hidden).toHaveValue('');await expect(list).toBeHidden();
  release();await expect(list).toBeVisible();await input.press('Tab');
  await expect(list).toBeHidden();await expect(hidden).toHaveValue('');
  await input.focus();await expect(list).toBeVisible();await list.getByRole('option').first().click();
  await expect(hidden).toHaveValue(String(customer.id));
 }finally{release();await page.unroute('**/contracts/customer_search.php?query=*');}
 await input.fill(customer.inn);await expect(list).toBeVisible();await input.press('ArrowDown');
 const scan=await new AxeBuilder({page}).include('#contractForm').withTags(['wcag2a','wcag2aa','wcag21aa']).analyze();
 expect(scan.violations.map(v=>v.id)).toEqual([]);expect(errors).toEqual([]);
});

test('guarantee customer and tender lookups can be selected with the keyboard and changing customer clears both IDs',async({page})=>{
 const ref=refs();const customer=db('SELECT inn FROM customers WHERE id=?',[ref.customer]).rows[0];
 const tender=db('SELECT nomer_procedury FROM tenders WHERE id=?',[ref.tender]).rows[0];
 await loginPage(page);await page.goto('/bank_guarantees/create.php');
 const customerInput=page.locator('#customer-input'),tenderInput=page.locator('#tender-input');
 await customerInput.fill(customer.inn);await expect(page.locator('#customer-suggestions').getByRole('option')).toHaveCount(1);
 await customerInput.press('ArrowDown');await customerInput.press('Enter');await expect(page.locator('#customer_id')).toHaveValue(String(ref.customer));
 await tenderInput.fill(tender.nomer_procedury);await expect(page.locator('#tender-suggestions').getByRole('option')).toHaveCount(1);
 await tenderInput.press('ArrowDown');await tenderInput.press('Enter');await expect(page.locator('#tender_id')).toHaveValue(String(ref.tender));
 await customerInput.fill('New unselected customer');
 await expect(page.locator('#customer_id')).toHaveValue('');await expect(page.locator('#tender_id')).toHaveValue('');await expect(tenderInput).toHaveValue('');
 await expect(page.locator('#tender-suggestions')).toBeHidden();await expect(tenderInput).toHaveAttribute('aria-expanded','false');
});

test('tender platform button lookup keeps focus on the combobox and uses existing selection callbacks',async({page,playwright})=>{
 const admin=await session(playwright);const ids=[];const prefix='QA-Keyboard-'+Date.now();
 const write=data=>admin.api.post('/settings/dict_handler.php',{headers:{'X-CSRF-Token':admin.csrf},data:{table:'trade_platforms',...data}});
 try{
  for(const suffix of [' A',' B']){const response=await write({action:'add',name:prefix+suffix});expect(response.status()).toBe(200);const body=await response.json();expect(body.success).toBe(true);ids.push(body.id);}
  await page.setViewportSize({width:390,height:900});await loginPage(page);await page.goto('/tenders/create.php');
  const input=page.locator('#platform_query'),list=page.locator('#platform_result');
  await input.fill(prefix);await input.press('Enter');await expect(list.getByRole('option')).toHaveCount(2);
  await expect(input).toBeFocused();await input.press('ArrowDown');await input.press('ArrowDown');
  await expect(list.getByRole('option').nth(1)).toHaveAttribute('aria-selected','true');
  await input.press('ArrowUp');await input.press('Enter');
  await expect(page.locator('#torgovaya_ploshchadka_id')).toHaveValue(String(ids[0]));await expect(input).toHaveValue(prefix+' A');
  await expect(input).toHaveAttribute('aria-expanded','false');
  await input.fill(prefix);await input.press('Enter');await expect(list.getByRole('option')).toHaveCount(2);
  await input.press('Tab');await expect(page.locator('#torgovaya_ploshchadka_id')).toHaveValue('');await expect(list).toBeHidden();
 }finally{for(const id of ids){const response=await write({action:'delete',id});expect(response.status()).toBe(200);}await admin.api.dispose();}
});
