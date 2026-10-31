const { chromium } = require('@playwright/test');
const { default: AxeBuilder } = require('@axe-core/playwright');
const fs = require('node:fs');
const path = require('node:path');
const outputRoot=process.env.UX_OUTPUT_DIR?path.resolve(process.env.UX_OUTPUT_DIR):path.resolve(__dirname,'..','test-results','ux');
fs.mkdirSync(outputRoot,{recursive:true});
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
const users = JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const output = path.join(outputRoot,process.env.UX_REPORT || 'ux-audit');
fs.mkdirSync(output,{recursive:true});
const routes = ['/index.php','/instruction.php','/customers/index.php','/customers/create.php','/executors/create.php','/responsible_persons/create.php','/tenders/index.php','/tenders/create.php','/contracts/create.php','/bank_guarantees/create.php','/commercial_offers/create.php','/settings.php','/users/add.php'];
if(process.env.UX_INCLUDE_RECORDS==='1') {
 const ids=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-ux-records.json'),'utf8'));
 for(const [section,key] of [['customers','customer'],['executors','employee'],['responsible_persons','responsible_persons'],['tenders','tender'],['contracts','contracts'],['bank_guarantees','bank_guarantees'],['commercial_offers','commercial_offers']]) {
  if(!routes.includes(`/${section}/index.php`)) routes.push(`/${section}/index.php`);
  routes.push(`/${section}/edit.php?id=${ids[key]}`);
  if(['customers','executors','responsible_persons','tenders'].includes(section)) {
   routes.push(`/${section}/card.php?id=${ids[key]}`,`/${section}/card_print.php?id=${ids[key]}`);
  }
 }
 for(const tab of ['dictionaries','permissions','platform','templates','backup','seo']) routes.push('/settings.php?tab='+tab);
}
let browser;
(async()=> {
 browser = await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
 const context=await browser.newContext();
 const page=await context.newPage();
 const errors=[];
 page.on('pageerror',error=>errors.push(error.message));
 await page.goto(base+'/login.php');
 await page.locator('#login').fill(users.qa_admin.username);
 await page.locator('#password').fill(users.qa_admin.password);
 await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
 if (process.env.UX_THEME) {
   await page.goto(base+'/settings.php?tab=templates');
   const form=page.locator('form').filter({has:page.locator(`input[name="theme_name"][value="${process.env.UX_THEME}"]`)});
   const button=form.getByRole('button');
   if(await button.isEnabled()) { await button.click(); await page.waitForLoadState('domcontentloaded'); }
 }
 const records=[];
 for(const width of (process.env.UX_WIDTHS || '360,390,768,1280').split(',').map(Number)) {
  await page.setViewportSize({width,height:900});
  for(const route of (process.env.UX_ROUTES ? process.env.UX_ROUTES.split(',') : routes)) {
   const response=await page.goto(base+route);
   await page.waitForLoadState('domcontentloaded');
   const metrics=await page.evaluate(()=>({title:document.title,scroll:document.documentElement.scrollWidth,layoutWidth:innerWidth,h1:document.querySelectorAll('h1').length,formActions:[...document.querySelectorAll('form')].map(f=>f.getAttribute('action')),unlabelled:[...document.querySelectorAll('input:not([type=hidden]):not([type=submit]):not([type=button]),select,textarea')].filter(el=>el.getClientRects().length&&!el.labels?.length&&!el.getAttribute('aria-label')&&!el.getAttribute('aria-labelledby')).map(el=>el.name)}));
   const axe=process.env.UX_AXE==='0'?{violations:[]}:await new AxeBuilder({page}).withTags(['wcag2a','wcag2aa','wcag21aa']).analyze();
   const violations=axe.violations.map(v=>({id:v.id,impact:v.impact,nodes:v.nodes.map(n=>({target:n.target,summary:n.failureSummary})).slice(0,8)}));
   records.push({width,route,status:response.status(),...metrics,violations});
   fs.writeFileSync(path.join(output,'progress.json'),JSON.stringify({completed:records.length,width,route}));
   if(process.env.UX_SCREENSHOTS==='1'||['/index.php','/tenders/create.php','/customers/create.php','/settings.php'].includes(route)) await page.screenshot({path:path.join(output,`${width}-${route.replace(/[^a-zA-Z0-9_.-]/g,'-')}.png`),fullPage:true});
  }
 }
 await page.goto(base+'/settings.php?tab=templates');
 const themeDefault=await page.locator('input[name=theme_name][value=default]').count();
 fs.writeFileSync(path.join(output,'results.json'),JSON.stringify({browser:'Microsoft Edge headless',records,errors,themeDefault},null,2));
 const summary={pages:records.length,overflow:records.filter(x=>x.scroll>x.width+1).map(({route,width,scroll})=>({route,width,scroll})),httpErrors:records.filter(x=>x.status>=400).map(({route,status})=>({route,status})),unlabelled:records.filter(x=>x.unlabelled.length).map(({route,width,unlabelled})=>({route,width,unlabelled})),violations:records.filter(x=>x.violations.length).map(({route,width,violations})=>({route,width,ids:violations.map(x=>x.id)})),errors};
 fs.writeFileSync(path.join(output,'summary.json'),JSON.stringify(summary,null,2));
 console.log(JSON.stringify(summary));
 if(summary.overflow.length||summary.httpErrors.length||summary.unlabelled.length||summary.violations.length||summary.errors.length)process.exitCode=1;
 await browser.close();
})().catch(error=>{console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
