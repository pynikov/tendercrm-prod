const {firefox,webkit}=require('@playwright/test');
const fs=require('node:fs');const path=require('node:path');
const outputRoot=process.env.UX_OUTPUT_DIR?path.resolve(process.env.UX_OUTPUT_DIR):path.resolve(__dirname,'..','test-results','ux');
fs.mkdirSync(outputRoot,{recursive:true});
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const refs=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-ux-records.json'),'utf8'));
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
const results=[];let browser;
(async()=>{
 for(const [engine,type] of [['firefox',firefox],['webkit',webkit]]){
  try { browser=await type.launch({headless:true}); }
  catch(error) { results.push({engine,status:'unavailable',reason:error.message.split('\n')[0],passed:null}); continue; }
  const context=await browser.newContext({viewport:{width:390,height:844},...(engine==='webkit'?{hasTouch:true,isMobile:true}:{})});
  const page=await context.newPage();const errors=[];page.on('pageerror',error=>errors.push(error.message));
  await page.goto(base+'/login.php');
  await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
  await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
  const routes=['/index.php','/customers/create.php',`/customers/card.php?id=${refs.customer}`,'/tenders/create.php',`/contracts/edit.php?id=${refs.contracts}`,'/responsible_persons/create.php',`/tenders/card_print.php?id=${refs.tender}`,'/settings.php?tab=dictionaries','/settings.php?tab=permissions','/users/edit.php?id=1'];
  for(const width of [360,390,768,1280]){
   await page.setViewportSize({width,height:900});
   for(const route of routes){
    const response=await page.goto(base+route);await page.waitForLoadState('domcontentloaded');
    const geometry=await page.evaluate(()=>({scroll:document.documentElement.scrollWidth,layoutWidth:innerWidth,h1:document.querySelectorAll('h1').length}));
    results.push({engine,version:browser.version(),width,route,status:response.status(),...geometry,passed:response.status()===200&&geometry.scroll<=width+1&&geometry.h1===1});
   }
  }
  await page.setViewportSize({width:390,height:844});await page.goto(base+'/index.php');
  const menu=page.getByRole('button',{name:'Меню',exact:true});await menu.click();
  const expanded=await page.getByRole('navigation',{name:'Основная навигация'}).isVisible();await page.keyboard.press('Escape');
  results.push({engine,interaction:'Mobile menu opens and Escape closes',passed:expanded&&!(await page.getByRole('navigation',{name:'Основная навигация'}).isVisible())});
  results.push({engine,interaction:'No page JavaScript errors',passed:errors.length===0,errors});
  await browser.close();browser=null;
 }
 const output=path.join(outputRoot,'ux-engines.json');fs.writeFileSync(output,JSON.stringify({results},null,2));
 console.log(JSON.stringify({checks:results.filter(r=>r.passed!==null).length,passed:results.filter(r=>r.passed).length,unavailable:results.filter(r=>r.passed===null),failures:results.filter(r=>r.passed===false)}));
 if(results.some(r=>r.passed===false)||(process.env.UX_ALLOW_UNAVAILABLE!=='1'&&results.some(r=>r.passed===null)))process.exitCode=1;
})().catch(error=>{console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
