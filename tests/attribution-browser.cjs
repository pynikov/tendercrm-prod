'use strict';
// Real renderer/guard in an offline browser fixture. No DB, sessions or application HTTP.
const fs=require('node:fs'),path=require('node:path'),{execFileSync}=require('node:child_process');
const {chromium,expect}=require('@playwright/test');
const root=path.resolve(__dirname,'..'),php=process.env.TENDERCRM_PHP_BINARY||'php',args=JSON.parse(process.env.TENDERCRM_PHP_ARGS||'[]');
const html=execFileSync(php,[...args,'-r',"require $argv[1];echo '<!doctype html><html lang=\"ru\"><meta charset=\"utf-8\"><body><main>Offline attribution regression</main>'.TenderAttribution::html().'</body></html>';",path.join(root,'app/attribution.php')],{encoding:'utf8',windowsHide:true});
const mutators={remove:e=>e.remove(),hidden:e=>e.hidden=true,display:e=>e.style.setProperty('display','none','important'),opacity:e=>e.style.setProperty('opacity','0','important'),font:e=>e.style.setProperty('font-size','0px','important'),owner:e=>e.children[1].textContent='Different owner',link:e=>e.querySelector('a').href='https://example.invalid/',duplicate:e=>e.after(e.cloneNode(true))};
(async()=>{
 const channel=process.env.TENDERCRM_BROWSER_CHANNEL||(process.platform==='win32'?'msedge':undefined);
 const browser=await chromium.launch({headless:true,...(channel&&channel!=='chromium'?{channel}:{})});let checked=0;
 try{
  const context=await browser.newContext({viewport:{width:390,height:900}});
  await context.route('**/*',route=>{const u=new URL(route.request().url());if(u.origin!=='http://attribution.invalid')throw Error('Unexpected network');if(u.pathname==='/')return route.fulfill({contentType:'text/html; charset=utf-8',body:html});const f=path.join(root,u.pathname.slice(1));if(!['/assets/attribution.js','/assets/attribution.css'].includes(u.pathname))throw Error('Unexpected asset');return route.fulfill({contentType:f.endsWith('.js')?'text/javascript':'text/css',body:fs.readFileSync(f)});});
  const page=await context.newPage();page.setDefaultTimeout(8000);
  const settle=()=>page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(()=>requestAnimationFrame(resolve)))));
  const fresh=async()=>{await page.setViewportSize({width:390,height:900});await page.goto('http://attribution.invalid/');await settle();await expect(page.locator('#attribution-integrity-title')).toHaveCount(0);};
  await fresh();for(const width of [1,320,1,768,1,390]){await page.setViewportSize({width,height:width===1?1:900});await settle();await expect(page.locator('#attribution-integrity-title')).toHaveCount(0);}checked++;
  for(const width of [390,1])for(const [name,mutate] of Object.entries(mutators)){
   await fresh();await page.setViewportSize({width,height:width===1?1:900});await settle();await page.locator('#wdsr-attribution').evaluate(mutate);await expect(page.locator('#attribution-integrity-title')).toHaveCount(1);await page.setViewportSize({width:390,height:900});await expect(page.locator('#wdsr-attribution')).toHaveCount(1);checked++;
  }
  await context.close();console.log(JSON.stringify({status:'passed',checks:checked,real_browser:true,database_used:false,external_network:false,transient_one_pixel_viewport_accepted:true,semantic_tamper_blocked_even_when_minimized:true}));
 }finally{await browser.close();}
})().catch(()=>{console.error('Offline attribution browser regression failed.');process.exitCode=1;});
