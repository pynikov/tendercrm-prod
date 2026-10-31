const {test,expect}=require('@playwright/test');
const {loginPage}=require('./helpers');

for(const width of [390,1440]){
 test(`browser login, section navigation and POST logout at ${width}px`,async({page})=>{
  await page.setViewportSize({width,height:900});
  const errors=[];page.on('pageerror',error=>errors.push(error.message));
  await loginPage(page);
  await expect(page.locator('main')).toBeVisible();
  const openNavigation=async()=>{
   const button=page.getByRole('button',{name:'Меню',exact:true});
   if(await button.isVisible()&&await button.getAttribute('aria-expanded')==='false')await button.click();
  };
  await openNavigation();
  await page.getByRole('navigation',{name:'Основная навигация'}).getByRole('link',{name:'Заказчики',exact:true}).click();
  await expect(page).toHaveURL(/customers\/index\.php$/);
  await expect(page.locator('main h1').first()).toContainText('Заказчики');
  expect(await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth+1)).toBe(true);
  await openNavigation();
  await page.locator('.nav-logout').click();
  await expect(page).toHaveURL(url=>url.pathname==='/'&&url.search===''&&url.hash==='');
  await expect(page.getByLabel('Пароль',{exact:true})).toHaveValue('');
  expect(errors).toEqual([]);
 });
}
