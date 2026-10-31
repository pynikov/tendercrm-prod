// Bounded local acceptance for the five requested layout corrections.
const {chromium}=require('@playwright/test');
const fs=require('node:fs');
const path=require('node:path');
const root=path.resolve(__dirname,'..');
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['localhost','127.0.0.1'].includes(new URL(base).hostname))throw Error('Local synthetic QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const output=path.resolve(process.env.UX_OUTPUT_DIR||path.join(root,'test-results','layout-five-fixes'));
fs.mkdirSync(output,{recursive:true});
const customerOnly=process.env.UX_CUSTOMER_ONLY==='1';
const report=customerOnly?JSON.parse(fs.readFileSync(path.join(output,'report.json'),'utf8')):{started:new Date().toISOString(),browser:'Microsoft Edge',records:[],errors:[]};
const save=()=>fs.writeFileSync(path.join(output,'report.json'),JSON.stringify(report,null,2));
function measurements(){
 const visible=e=>e.getClientRects().length&&getComputedStyle(e).visibility!=='hidden'&&!e.closest('[hidden]');
 const edges=e=>{const r=e.getBoundingClientRect(),s=getComputedStyle(e);return {left:r.left+parseFloat(s.paddingLeft),right:r.right-parseFloat(s.paddingRight)};};
 const failures=[];
 const main=document.querySelector('main.content'),header=document.querySelector('.main-header .header-inner');
 const gutters={header:edges(header),content:edges(main)};
 if(Math.abs(gutters.header.left-gutters.content.left)>1||Math.abs(gutters.header.right-gutters.content.right)>1)failures.push({rule:'header-content-gutters',gutters});
 if(document.documentElement.scrollWidth>innerWidth+1)failures.push({rule:'document-overflow',width:document.documentElement.scrollWidth});
 let year;
 const select=document.querySelector('.dashboard-year select'),button=document.querySelector('.dashboard-year button');
 if(select&&button){const a=select.getBoundingClientRect(),b=button.getBoundingClientRect();year={select:{top:a.top,bottom:a.bottom,height:a.height},button:{top:b.top,bottom:b.bottom,height:b.height}};if(Math.abs(a.top-b.top)>1||Math.abs(a.bottom-b.bottom)>1)failures.push({rule:'year-controls-alignment',year});}
 const shadowChecks=[];
 for(const element of document.querySelectorAll('.main-nav a,.main-nav .nav-logout,.dashboard-stat,.ui-btn'))if(visible(element)){const shadow=getComputedStyle(element).boxShadow;shadowChecks.push({tag:element.tagName,class:element.className,shadow});if(shadow!=='none')failures.push({rule:'raised-component-shadow',tag:element.tagName,class:element.className,shadow});}
 const grids=[];
 for(const table of document.querySelectorAll('table.crm-table'))if(visible(table)){
  const card=table.classList.contains('is-card-layout')||getComputedStyle(table).display!=='table';
  const grid={card,cells:0};
  if(!card)for(const cell of table.querySelectorAll('th,td'))if(visible(cell)){
   grid.cells++;
   const s=getComputedStyle(cell),borders=['Top','Right','Bottom','Left'].map(side=>({side,width:parseFloat(s['border'+side+'Width']),style:s['border'+side+'Style']}));
   if(borders.some(b=>b.width<=0||['none','hidden'].includes(b.style)))failures.push({rule:'missing-table-grid-border',class:cell.className,borders});
  }
  grids.push(grid);
 }
 return {theme:document.body.className,viewport:innerWidth,gutters,year,shadowChecks:shadowChecks.length,grids,failures};
}
let browser;
(async()=>{
 browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
 const page=await browser.newPage();
 page.on('pageerror',error=>report.errors.push(error.message));
 const account=users.qa_admin;
 await page.goto(base+'/login.php');
 await page.locator('#login').fill(account.username);
 await page.locator('#password').fill(account.password);
 await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
 for(const theme of ['default','minimal']){
  await page.goto(base+'/settings.php?tab=templates');
  const form=page.locator('form').filter({has:page.locator(`input[name=theme_name][value=${theme}]`)});
  if(await form.getByRole('button').isEnabled()){await form.getByRole('button').click();await page.waitForLoadState('domcontentloaded');}
  for(const width of [320,390,768,1280,1440,1920]){
   await page.setViewportSize({width,height:1000});
   const routes=customerOnly?[]:[['dashboard','/index.php'],['registry','/bank_guarantees/index.php?bank=СИНТЕТИЧЕСКИЙ'],['dictionaries','/settings.php?tab=dictionaries']];
   if([390,1440].includes(width))routes.push(['customers','/customers/index.php?filter_name=СИНТЕТИЧЕСКОЕ']);
   for(const [key,route] of routes){
    const response=await page.goto(base+route);
    await page.evaluate(()=>document.fonts.ready);
    await page.waitForTimeout(80);
    const record={theme,width,key,route,status:response.status(),...await page.evaluate(measurements)};
    if(record.status!==200)record.failures.push({rule:'http-status',status:record.status});
    await page.screenshot({path:path.join(output,`${theme}-${width}-${key}.png`),fullPage:true});
    if(key==='dashboard'){
     const brand=page.locator('.main-header a.brand-home').first();
     if(!await brand.count())record.failures.push({rule:'brand-home-anchor-missing'});
     else{
      const href=await brand.getAttribute('href');
      const destination=new URL(href,page.url());
      record.brandHref=destination.pathname;
      if(destination.pathname!==new URL(base+'/index.php').pathname)record.failures.push({rule:'brand-home-href',path:destination.pathname});
      else{await brand.click();await page.waitForLoadState('domcontentloaded');if(new URL(page.url()).pathname!==destination.pathname)record.failures.push({rule:'brand-home-real-click'});else record.brandClick=true;}
     }
    }
    report.records.push(record);save();
   }
  }
 }
 await page.goto(base+'/settings.php?tab=templates');
 const restore=page.locator('form').filter({has:page.locator('input[name=theme_name][value=default]')});
 if(await restore.getByRole('button').isEnabled())await restore.getByRole('button').click();
 report.finished=new Date().toISOString();save();
 const summary={views:report.records.length,failures:report.records.filter(r=>r.failures.length).map(({theme,width,key,failures})=>({theme,width,key,failures})),errors:report.errors,output};
 console.log(JSON.stringify(summary,null,2));
 if(summary.failures.length||summary.errors.length)process.exitCode=1;
})().catch(error=>{report.errors.push(error.message);save();console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
