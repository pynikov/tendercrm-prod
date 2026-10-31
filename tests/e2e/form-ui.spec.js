const {test,expect}=require('@playwright/test');
const {session,loginPage}=require('./helpers');

test('dictionary editor supports keyboard, cancel and recoverable inline failures',async({page})=>{
 const errors=[],dialogs=[];page.on('pageerror',error=>errors.push(error.message));page.on('dialog',async dialog=>{dialogs.push(dialog.message());await dialog.dismiss();});
 await page.setViewportSize({width:390,height:900});await loginPage(page);await page.goto('/settings.php?tab=dictionaries');
 const block=page.locator('[data-dictionary]').first(),table=await block.getAttribute('data-dictionary');
 const add=block.locator('.btn-add-dict-item'),form=block.locator('.dict-add-form'),field=form.locator('input');
 await add.click();await expect(field).toBeFocused();await expect(add).toHaveAttribute('aria-expanded','true');
 await field.fill('Новое тестовое значение');await field.press('Escape');await expect(form).toBeHidden();await expect(add).toBeFocused();
 await add.click();await expect(field).toHaveValue('');
 let requests=0;
 await page.route('**/settings/dict_handler.php',async route=>{requests++;await route.fulfill({status:422,contentType:'application/json',body:JSON.stringify({success:false,error:'Это название уже существует.'})});});
 await field.fill('Повторное название');await field.press('Enter');
 await expect(block.locator('.dict-feedback')).toHaveText('Это название уже существует.');await expect(field).toHaveValue('Повторное название');await expect(form.getByRole('button',{name:'Добавить',exact:true})).toBeEnabled();
 await field.press('Escape');
 const row=block.locator('tbody tr[id]').first(),edit=row.locator('.btn-edit');
 const name=row.locator('.dict-edit-input').first(),order=row.locator('.dict-order-input');
 const originalName=await name.inputValue(),originalOrder=await order.inputValue();
 await edit.click();await expect(name).toBeFocused();await name.fill('Несохранённое название');await order.fill('100');await order.press('Escape');
 await expect(name).toHaveValue(originalName);await expect(order).toHaveValue(originalOrder);await expect(edit).toBeFocused();
 await edit.click();await name.fill('Другое название');await name.press('Enter');await expect(block.locator('.dict-feedback')).toHaveText('Это название уже существует.');await expect(name).toHaveValue('Другое название');
 expect(requests).toBe(2);expect(dialogs).toEqual([]);expect(errors).toEqual([]);expect(table).toBeTruthy();
});

test('business form labels are associated without client JavaScript',async({browser,playwright})=>{
 const admin=await session(playwright);const state=await admin.api.storageState();
 const context=await browser.newContext({javaScriptEnabled:false,viewport:{width:390,height:900}});await context.addCookies(state.cookies);const page=await context.newPage();
 try {
  for(const module of ['tenders','customers','executors','responsible_persons','contracts','bank_guarantees','commercial_offers']){
   await page.goto((process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107')+'/'+module+'/create.php');
   const unlabeled=await page.locator('main form').evaluateAll(forms=>forms.flatMap(form=>Array.from(form.querySelectorAll('input:not([type=hidden]):not([type=submit]),select,textarea')).filter(field=>!field.labels?.length&&!field.getAttribute('aria-label')).map(field=>field.name||field.id)));
   expect(unlabeled,module).toEqual([]);
  }
 } finally {await context.close();await admin.api.dispose();}
});

test('account employee selector escapes stored profile text',async({page,playwright})=>{
 const {payload,create,purgeFixtures}=require('./fixtures');
 const admin=await session(playwright),owned=[],errors=[],dialogs=[];
 page.on('pageerror',error=>errors.push(error.message));
 page.on('dialog',async dialog=>{dialogs.push(dialog.type());await dialog.dismiss();});
 try {
  const data=payload('executors');
  data.fio_ispolnitelya='QA profile '+Date.now()+' <img src=x onerror="window.__qaEmployeeXss=1"> <b>Руководитель</b>';
  const employee=await create(admin.api,admin.csrf,'executors',data);owned.push(['executors',employee.id]);
  // Read the real server-rendered stored profile; do not inject a synthetic DOM option.
  await loginPage(page);await page.goto('/users/add.php');
  const select=page.locator('#executor_id'),option=select.locator('option[value="'+employee.id+'"]');
  await expect(option).toHaveCount(1);await expect(option).toHaveText(data.fio_ispolnitelya);
  await expect(select.locator('img,b,script')).toHaveCount(0);
  expect(await page.evaluate(()=>window.__qaEmployeeXss)).toBeUndefined();
  await select.selectOption(String(employee.id));await expect(select).toHaveValue(String(employee.id));
  await expect(select.locator('option:checked')).toHaveText(data.fio_ispolnitelya);
  expect(dialogs).toEqual([]);expect(errors).toEqual([]);
 } finally {purgeFixtures(owned);await admin.api.dispose();}
});
