// Genuine responsive acceptance: semantic geometry AND saved visual evidence.
// QA-only, browser-only theme previews. Never writes the active theme to the database.
const {chromium,webkit,firefox}=require('@playwright/test');
const fs=require('node:fs');const path=require('node:path');const crypto=require('node:crypto');
const {geometryAudit}=require('./visual-geometry.cjs');
const root=path.resolve(__dirname,'..');const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['127.0.0.1','localhost'].includes(new URL(base).hostname))throw Error('Local QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const fixtures=JSON.parse(fs.readFileSync(process.env.UX_FIXTURE_PATH||path.join(__dirname,'.qa-visual-records.json'),'utf8'));
if(!fixtures.completed||!fixtures.synthetic||fixtures.base!==new URL(base).origin)throw Error('Complete long synthetic visual fixtures required');
const output=path.resolve(process.env.UX_OUTPUT_DIR||path.join(root,'test-results','visual-matrix-'+new Date().toISOString().replace(/[:.]/g,'-')));fs.mkdirSync(output,{recursive:true});
const widths=(process.env.UX_WIDTHS||'320,360,390,768,1280,1440,1920').split(',').map(Number);
const themes=(process.env.UX_THEMES||'default,minimal').split(',');
const sections=['customers','executors','responsible_persons','tenders','contracts','bank_guarantees','commercial_offers'];
const ref={customers:'customer',executors:'employee',responsible_persons:'responsible_persons',tenders:'tender',contracts:'contracts',bank_guarantees:'bank_guarantees',commercial_offers:'commercial_offers'};
const routes=[{key:'dashboard',url:'/index.php'},{key:'instruction',url:'/instruction.php'},{key:'profile',url:'/profile.php'},{key:'record-history',url:'/history.php?section=customers&id='+fixtures.refs.customer}];
const filters={customers:'filter_name=СИНТЕТИЧЕСКОЕ',executors:'fio=СИНТЕТИЧЕСКИЙ',responsible_persons:'customer_id='+fixtures.refs.customer,tenders:'filter_obekt=СИНТЕТИЧЕСКАЯ&show_all_months=1',contracts:'filter_predmet=СИНТЕТИЧЕСКИЙ',bank_guarantees:'bank=СИНТЕТИЧЕСКИЙ',commercial_offers:'tema=СИНТЕТИЧЕСКОЕ'};
for(const section of sections){
 routes.push({key:section+'-registry',url:`/${section}/index.php?${filters[section]}&per_page=25`,registry:section},
  {key:section+'-create',url:`/${section}/create.php`},
  {key:section+'-edit',url:`/${section}/edit.php?id=${fixtures.refs[ref[section]]}`});
 routes.push({key:section+'-card',url:`/${section}/card.php?id=${fixtures.refs[ref[section]]}`},{key:section+'-print-preview',url:`/${section}/card_print.php?id=${fixtures.refs[ref[section]]}`,print:true});
}
for(const tab of ['users','permissions','dictionaries','templates','seo','platform','backup','history'])routes.push({key:'settings-'+tab,url:'/settings.php?tab='+tab});
routes.push({key:'settings-dictionary-add',url:'/settings.php?tab=dictionaries',state:'dictionary-add'},
 {key:'settings-dictionary-edit',url:'/settings.php?tab=dictionaries',state:'dictionary-edit'},
 {key:'users-create',url:'/users/add.php'},
 {key:'users-edit',url:'/settings.php?tab=users',state:'user-edit'});
const sourceFiles=()=>{
 const paths=[];const visit=dir=>{for(const e of fs.readdirSync(path.join(root,dir),{withFileTypes:true})){const rel=path.join(dir,e.name);if(e.isDirectory())visit(rel);else if(/\.(?:php|css|js|svg)$/.test(e.name))paths.push(rel);}};
 for(const d of ['assets','themes','settings'])visit(d);
 for(const s of sections)visit(s);
 for(const f of ['header.php','footer.php','settings.php','index.php'])paths.push(f);
 return Object.fromEntries(paths.sort().map(f=>[f.replaceAll('\\','/'),crypto.createHash('sha256').update(fs.readFileSync(path.join(root,f))).digest('hex')]));
};
const report={started:new Date().toISOString(),widths,themes,expectedViews:widths.length*themes.length*routes.filter(r=>!process.env.UX_ROUTES||process.env.UX_ROUTES.split(',').includes(r.key)).length,initialSourceHashes:sourceFiles(),records:[],errors:[],manualReviewRequired:true};
function save(){fs.writeFileSync(path.join(output,'report.json'),JSON.stringify(report,null,2));}
function summary(){return {views:report.records.length,expectedViews:report.expectedViews,geometryFailures:report.records.reduce((n,r)=>n+(r.failures?.length||0),0),failedViews:report.records.filter(r=>r.failures?.length).length,ruleCounts:Object.fromEntries([...new Set(report.records.flatMap(r=>(r.failures||[]).map(f=>f.rule)))].map(rule=>[rule,report.records.reduce((n,r)=>n+(r.failures||[]).filter(f=>f.rule===rule).length,0)])),errors:report.errors,output};}
let browser,page,original,previewTheme=themes[0],closing=false;
(async()=>{
 const engine=process.env.UX_ENGINE||'chromium';const driver={chromium,webkit,firefox}[engine];if(!driver)throw Error('Unknown browser engine');
 browser=await driver.launch({...(engine==='chromium'?{channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge'}:{}),headless:true});report.browser={engine,version:browser.version()};page=await browser.newPage({viewport:{width:1440,height:1000}});page.setDefaultNavigationTimeout(60000);page.setDefaultTimeout(10000);
 await page.route('**/*',async route=>{const request=route.request(),url=new URL(request.url());try{if(!['GET','HEAD'].includes(request.method())&&!(request.method()==='POST'&&url.origin===base&&url.pathname==='/login.php')){report.errors.push({message:'Unexpected mutation blocked',path:url.pathname});return route.abort();}if(request.method()==='GET'&&request.resourceType()==='document'&&url.origin===base){const response=await route.fetch();if((response.headers()['content-type']||'').includes('text/html')){const body=(await response.text()).replace(/theme-(?:default|minimal)/g,'theme-'+previewTheme).replace(/\/themes\/(?:default|minimal)\//g,'/themes/'+previewTheme+'/'),headers={...response.headers()};delete headers['content-length'];delete headers['content-encoding'];return route.fulfill({response,body,headers});}return route.fulfill({response});}return route.continue();}catch(e){if(!closing)report.errors.push({message:e.message.split('\n')[0]});await route.abort().catch(()=>{});}});
 page.on('dialog',dialog=>dialog.accept());
 page.on('pageerror',error=>report.errors.push({route:new URL(page.url()).pathname,message:error.message}));
 await page.goto(base+'/login.php',{waitUntil:'domcontentloaded'});await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
 await Promise.all([page.waitForURL('**/index.php',{waitUntil:'domcontentloaded'}),page.getByRole('button',{name:'Войти в систему'}).click()]);
 original=await page.locator('body').evaluate(el=>el.classList.contains('theme-minimal')?'minimal':'default');
 for(const theme of themes){previewTheme=theme;
  for(const width of widths){await page.setViewportSize({width,height:1000});
   for(const route of routes){
    if(process.env.UX_ROUTES&&!process.env.UX_ROUTES.split(',').includes(route.key))continue;
    const response=await page.goto(base+route.url,{waitUntil:'domcontentloaded'});
    await page.evaluate(()=>document.fonts.ready);await page.waitForTimeout(40);
    const failures=[];if(response.status()!==200)failures.push({rule:'http-error',status:response.status()});
    if(route.registry){const synthetic=await page.locator('table tbody').allTextContents();if(!synthetic.some(t=>t.includes('СИНТЕТИЧЕСК')))failures.push({rule:'long-synthetic-fixture-not-rendered'});}
    if(route.state==='dictionary-add'){
     await page.locator('.btn-add-dict-item').first().click();await page.locator('.dict-add-form').first().waitFor({state:'visible'});
    }else if(route.state==='dictionary-edit'){
     await page.locator('.dict-table .btn-edit').first().click();
    }else if(route.state==='user-edit'){
     const href=await page.locator('.users-table a[href*="users/edit.php"]').first().getAttribute('href');
     await page.goto(new URL(href,base).href,{waitUntil:'domcontentloaded'});
    }
    let seoFormCount;
    if(route.key==='settings-seo'&&process.env.UX_REQUIRE_SEO_FORMS==='1'){
     seoFormCount=await page.locator('#seo-tab form:visible').count();
     if(seoFormCount<1)failures.push({rule:'populated-seo-form-required',count:seoFormCount});
    }
    const metrics=await page.evaluate(geometryAudit);
    if(!route.print&&metrics.theme!==theme)failures.push({rule:'actual-theme-does-not-match',expected:theme,actual:metrics.theme});
    const shot=`${theme}-${width}-${route.key}.png`;
    await page.screenshot({path:path.join(output,shot),fullPage:true,animations:'disabled'});
    const row={...metrics,theme,actualTheme:metrics.theme,printThemeIndependent:Boolean(route.print),width,key:route.key,url:route.url,status:response.status(),seoFormCount,failures:[...failures,...metrics.failures],screenshot:shot};
    report.records.push(row);save();
   }
   console.log(JSON.stringify({theme,width,...summary()}));
  }
 }

 report.finalSourceHashes=sourceFiles();report.changedSources=Object.keys(report.initialSourceHashes).filter(f=>report.initialSourceHashes[f]!==report.finalSourceHashes[f]);report.finished=new Date().toISOString();
 if(report.changedSources.length)report.errors.push({message:'Source files changed during acceptance: rerun on frozen source',files:report.changedSources});
 save();const result=summary();fs.writeFileSync(path.join(output,'summary.json'),JSON.stringify(result,null,2));console.log(JSON.stringify(result));
 if(result.geometryFailures||result.errors.length||result.views!==result.expectedViews)process.exitCode=1;
})().catch(error=>{report.errors.push({message:error.message});save();console.error(error.message);process.exitCode=1;}).finally(async()=>{
 closing=true;if(page)await page.unrouteAll({behavior:'ignoreErrors'});
 if(browser)await browser.close();
});
