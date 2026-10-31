const {chromium}=require('@playwright/test');const fs=require('node:fs');const path=require('node:path');const assert=require('node:assert/strict');
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['127.0.0.1','localhost'].includes(new URL(base).hostname))throw Error('Local QA only');
const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-visual-records.json'),'utf8'));
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
if(!fixture.extraBadgeFixtures||fixture.ids.executors.length!==2)throw Error('Enriched active/inactive synthetic fixtures required');
const output=path.resolve(process.env.UX_OUTPUT_DIR||path.join(__dirname,'..','test-results','visual-status'));fs.mkdirSync(output,{recursive:true});
(async()=>{const browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});const records=[];
try{const page=await browser.newPage({viewport:{width:1280,height:900}});page.setDefaultNavigationTimeout(60000);
await page.goto(base+'/login.php',{waitUntil:'domcontentloaded'});await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
await Promise.all([page.waitForURL('**/index.php',{waitUntil:'domcontentloaded'}),page.getByRole('button',{name:'Войти в систему'}).click()]);
for(const [number,id] of fixture.ids.executors.entries())for(const view of ['index','card','card_print']){
 const response=await page.goto(base+`/executors/${view}.php`+(view==='index'?'?fio=СИНТЕТИЧЕСКИЙ':'?id='+id),{waitUntil:'domcontentloaded'});
 const scope=view==='index'?page.locator('tbody tr').filter({has:page.locator('a[href*="id='+id+'"]')}):page.locator('body');
 const badge=scope.locator('.status-badge').first();const expected=number===0?'status-active':'status-inactive';
 const value=await badge.evaluate(el=>({classes:el.className,text:el.textContent.trim(),background:getComputedStyle(el).backgroundColor,color:getComputedStyle(el).color}));
 const preview=await page.locator('.print-table-scroll').evaluateAll(es=>es.map(el=>({width:el.clientWidth,scroll:el.scrollWidth,height:el.clientHeight,scrollHeight:el.scrollHeight})));
 const record={view,fixture:number===0?'active':'inactive',status:response.status(),expected,...value,preview};
 records.push(record);assert.equal(response.status(),200);assert.ok(value.classes.split(/\s+/).includes(expected),view+' wrong employee status class');assert.equal(value.text,number===0?'Работает':'Не работает');
 await page.screenshot({path:path.join(output,`${view}-${record.fixture}.png`),fullPage:true});
}
fs.writeFileSync(path.join(output,'report.json'),JSON.stringify({passed:records.length,records},null,2));console.log(JSON.stringify({passed:records.length,output,previewOverflow:records.filter(r=>r.preview.some(p=>p.scroll>p.width+1||p.scrollHeight>p.height+1)).map(r=>r.view)}));
}finally{await browser.close();}})().catch(error=>{console.error(error.message);process.exitCode=1;});
