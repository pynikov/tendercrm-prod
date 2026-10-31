const {chromium}=require('@playwright/test');
const fs=require('node:fs');const path=require('node:path');const crypto=require('node:crypto');
const root=path.resolve(__dirname,'..');
const output=path.join(root,'test-results','visual-baseline-'+new Date().toISOString().replace(/[:.]/g,'-'));fs.mkdirSync(output,{recursive:true});
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['127.0.0.1','localhost'].includes(new URL(base).hostname))throw Error('Local QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const routes=['/bank_guarantees/index.php','/customers/index.php','/settings.php?tab=dictionaries','/index.php'];
const hash=()=>crypto.createHash('sha256').update(fs.readFileSync(path.join(root,'assets/app.css'))).digest('hex');
(async()=>{const browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
try{const page=await browser.newPage();
await page.goto(base+'/login.php');await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
let original;const views=[];const initial=hash();
for(const theme of ['default','minimal']){
await page.goto(base+'/settings.php?tab=templates');if(!original)original=await page.locator('body').evaluate(el=>el.classList.contains('theme-minimal')?'minimal':'default');
const form=page.locator('form').filter({has:page.locator(`input[name=theme_name][value=${theme}]`)});if(await form.getByRole('button').isEnabled()){await form.getByRole('button').click();await page.waitForLoadState('domcontentloaded');}
for(const width of [390,1440]){await page.setViewportSize({width,height:1000});
for(const route of routes){const response=await page.goto(base+route);await page.evaluate(()=>document.fonts.ready);await page.waitForTimeout(80);
const shot=`${theme}-${width}-${route.replace(/[^a-zA-Z0-9]/g,'-')}.png`;
const metrics=await page.evaluate(()=>({theme:document.body.className,viewport:innerWidth,documentWidth:document.documentElement.scrollWidth,tables:[...document.querySelectorAll('table')].filter(t=>t.getClientRects().length).map(t=>({width:t.getBoundingClientRect().width,wrapper:t.parentElement.className,wrapperWidth:t.parentElement.clientWidth}))}));
await page.screenshot({path:path.join(output,shot),fullPage:true});views.push({theme,width,route,status:response.status(),appCssSha:hash(),screenshot:shot,...metrics});
}}
}
await page.goto(base+'/settings.php?tab=templates');const restore=page.locator('form').filter({has:page.locator(`input[name=theme_name][value=${original}]`)});if(await restore.getByRole('button').isEnabled())await restore.getByRole('button').click();
fs.writeFileSync(path.join(output,'report.json'),JSON.stringify({initialCssSha:initial,finalCssSha:hash(),views},null,2));console.log(JSON.stringify({output,views:views.length,initialCssSha:initial,finalCssSha:hash()}));
}finally{await browser.close();}})().catch(error=>{console.error(error.message);process.exitCode=1;});
