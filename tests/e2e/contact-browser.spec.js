const {test,expect}=require('@playwright/test');
const fs=require('fs');const path=require('path');
const {session,loginPage,db}=require('./helpers');const {create,payload,archiveRecord,purgeFixtures}=require('./fixtures');
const refs=()=>JSON.parse(fs.readFileSync(path.join(__dirname,'../.qa-records.json'),'utf8'));

for(const action of ['create','edit']){
 test(`contact ${action}: validation belongs to the contact form and cannot block POST logout`,async({page,playwright})=>{
  const admin=await session(playwright);let record;
  const errors=[],dialogs=[];page.on('pageerror',error=>errors.push(error.message));page.on('dialog',async dialog=>{dialogs.push(dialog.type());if(['confirm','beforeunload'].includes(dialog.type()))await dialog.accept();else await dialog.dismiss();});
  try{
   if(action==='edit')record=await create(admin.api,admin.csrf,'responsible_persons',payload('responsible_persons',refs()));
   await page.setViewportSize({width:action==='create'?390:1440,height:900});await loginPage(page);
   await page.goto('/responsible_persons/'+action+'.php'+(record?'?id='+record.id:'?customer_id='+refs().customer));
   const name=page.locator('#fio_otvetstvennogo'),position=page.locator('#dolzhnost');
   await name.fill('');await position.fill('');
   await page.locator('main form').getByRole('button',{name:action==='create'?'Добавить':'Сохранить изменения',exact:true}).click();
   await expect(name).toHaveAttribute('aria-invalid','true');await expect(position).toHaveAttribute('aria-invalid','true');
   await expect(name).toHaveAttribute('aria-describedby',/error_fio/);await expect(position).toHaveAttribute('aria-describedby',/error_dolzhnost/);
   await expect(page.locator('#error_fio')).toBeVisible();await expect(page.locator('#error_dolzhnost')).toBeVisible();
   await name.fill('Тестовый Контакт');await position.fill('Специалист');
   await expect(name).not.toHaveAttribute('aria-invalid','true');await expect(position).not.toHaveAttribute('aria-invalid','true');
   await expect(page.locator('#error_fio')).toBeHidden();await expect(page.locator('#error_dolzhnost')).toBeHidden();
   // Leave the unrelated business form invalid, then submit the navigation's own logout form.
   await name.fill('');await position.fill('');
   const menu=page.getByRole('button',{name:'Меню',exact:true});if(await menu.isVisible()&&await menu.getAttribute('aria-expanded')==='false')await menu.click();
   await page.locator('.nav-logout').click();await expect(page).toHaveURL(url=>url.pathname==='/'&&url.search===''&&url.hash==='');
   expect(dialogs).toEqual(action==='edit'?['confirm']:[]);expect(errors).toEqual([]);
  }finally{
   if(record){expect((await archiveRecord(admin.api,admin.csrf,'responsible_persons',record.id)).status()).toBe(303);expect(db('SELECT archived_at FROM responsible_persons WHERE id=?',[record.id]).rows[0].archived_at).toBeTruthy();purgeFixtures([['responsible_persons',record.id]]);}
   await admin.api.dispose();
  }
 });
}
