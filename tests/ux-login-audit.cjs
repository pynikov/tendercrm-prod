const {chromium}=require('@playwright/test');
const {default:AxeBuilder}=require('@axe-core/playwright');
const fs=require('node:fs');const path=require('node:path');
const outputRoot=process.env.UX_OUTPUT_DIR?path.resolve(process.env.UX_OUTPUT_DIR):path.resolve(__dirname,'..','test-results','ux');
fs.mkdirSync(outputRoot,{recursive:true});
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
let browser;
(async()=>{
 browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
 const context=await browser.newContext();
 const page=await context.newPage();
 const result=[];let theme;
 for(const width of [360,390,768,1280]){
  await page.setViewportSize({width,height:900});
  await page.goto(base+'/login.php');
  theme=await page.locator('body').getAttribute('class');
  const metrics=await page.evaluate(()=>({scroll:document.documentElement.scrollWidth,layoutWidth:innerWidth,main:document.querySelectorAll('main').length,h1:document.querySelectorAll('h1').length,labels:[...document.querySelectorAll('input:not([type=hidden])')].every(input=>input.labels.length)}));
  const axe=await new AxeBuilder({page}).withTags(['wcag2a','wcag2aa','wcag21aa']).analyze();
  result.push({width,theme,...metrics,violations:axe.violations.map(v=>({id:v.id,nodes:v.nodes.map(n=>n.target)}))});
  const directory=path.join(outputRoot,'ux-login');fs.mkdirSync(directory,{recursive:true});
  await page.screenshot({path:path.join(directory,`${theme}-${width}.png`),fullPage:true});
 }
 const output=path.join(outputRoot,'ux-login',`${theme}-results.json`);fs.writeFileSync(output,JSON.stringify(result,null,2));
 console.log(JSON.stringify({theme,views:result.length,overflow:result.filter(r=>r.scroll>r.width+1).length,violations:result.reduce((n,r)=>n+r.violations.length,0)}));
 if(result.some(r=>r.scroll>r.width+1||r.main!==1||r.h1!==1||!r.labels||r.violations.length))process.exitCode=1;
})().catch(error=>{console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
