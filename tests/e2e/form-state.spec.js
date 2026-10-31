const {test,expect}=require('@playwright/test');
const {session,loginPage,db}=require('./helpers');const {create,payload,archiveRecord,purgeFixtures}=require('./fixtures');

test('422 responses preserve selected customer label and ID in both create and edit forms',async({page,playwright})=>{
 test.setTimeout(180000);const admin=await session(playwright);const records=[];
 try{
  const first=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',first.id]);
  const second=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',second.id]);
  const data=payload('contracts',{customer:first.id});const original=await create(admin.api,admin.csrf,'contracts',data);records.push(['contracts',original.id]);
  await loginPage(page);
  async function choose(customer){
   await page.locator('#customer_search').fill(customer.inn);
   await page.locator('#search-suggestions li').filter({hasText:customer.polnoe_naimenovanie}).click();
   await expect(page.locator('#customer_id')).toHaveValue(String(customer.id));
   return page.locator('#customer_search').inputValue();
  }
  async function rejectAndRetry(customer,label,button){
   // A native number input accepts scientific notation; server-side decimal validation rejects it.
   await page.locator('[name=stoimost_dogovora]').fill('1e20');
   const response=page.waitForResponse(r=>r.request().method()==='POST'&&r.url().includes('/contracts/')&&r.status()===422);
   await page.locator('main form').getByRole('button',{name:button,exact:true}).click();await response;
   await expect(page.locator('.form-errors')).toBeVisible();
   await expect(page.locator('#customer_id')).toHaveValue(String(customer.id));
   await expect(page.locator('#customer_search')).toHaveValue(label);
   await page.locator('[name=stoimost_dogovora]').fill('1000.50');
   await page.locator('main form').getByRole('button',{name:button,exact:true}).click();
   await expect(page).toHaveURL(/contracts\/index\.php$/);
  }
  await page.goto('/contracts/edit.php?id='+original.id);const secondLabel=await choose(second);
  await rejectAndRetry(second,secondLabel,'Сохранить');
  expect(Number(db('SELECT customer_id FROM contracts WHERE id=?',[original.id]).rows[0].customer_id)).toBe(second.id);
  const next=payload('contracts',{customer:first.id});await page.goto('/contracts/create.php');
  for(const field of ['nomer_dogovora','predmet_dogovora','data_nachala','data_okonchaniya'])await page.locator('[name='+field+']').fill(next[field]);
  await page.locator('[name=avtoprodlenie_dogovora]').selectOption('НЕТ');const firstLabel=await choose(first);
  await rejectAndRetry(first,firstLabel,'Добавить');
  const saved=db('SELECT id,customer_id FROM contracts WHERE nomer_dogovora=?',[next.nomer_dogovora]).rows;expect(saved).toHaveLength(1);records.push(['contracts',saved[0].id]);expect(Number(saved[0].customer_id)).toBe(first.id);
 }finally{
  purgeFixtures(records);
  await admin.api.dispose();
 }
});
