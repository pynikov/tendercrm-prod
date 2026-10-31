// Native browser PDF evidence; only our explicitly synthetic long QA records.
const {chromium}=require('@playwright/test');const fs=require('node:fs');const path=require('node:path');
const {geometryAudit}=require('./visual-geometry.cjs');
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';if(!['127.0.0.1','localhost'].includes(new URL(base).hostname))throw Error('Local QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-visual-records.json'),'utf8'));if(!fixture.synthetic||!fixture.completed)throw Error('Synthetic QA fixtures required');
const output=path.resolve(process.env.UX_OUTPUT_DIR||path.join(__dirname,'..','test-results','visual-print'));fs.mkdirSync(output,{recursive:true});
(async()=>{const browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});const records=[];
try{const page=await browser.newPage({viewport:{width:1123,height:794}});page.setDefaultNavigationTimeout(60000);
await page.goto(base+'/login.php',{waitUntil:'domcontentloaded'});await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
await Promise.all([page.waitForURL('**/index.php',{waitUntil:'domcontentloaded'}),page.getByRole('button',{name:'Войти в систему'}).click()]);
for(const [section,key] of [['customers','customer'],['executors','employee'],['responsible_persons','responsible_persons'],['tenders','tender']]){
 await page.goto(base+`/${section}/card_print.php?id=${fixture.refs[key]}`,{waitUntil:'domcontentloaded'});
 await page.emulateMedia({media:'print'});await page.evaluate(()=>document.fonts.ready);
 const expected=await page.locator('.print-table-scroll td:not(.section-header),.note-box').allTextContents();
 if(!expected.some(s=>s.trim()))throw Error('Printed field coverage is empty for '+section);
 const metrics=await page.evaluate(geometryAudit);
 const buttonsVisible=await page.locator('.no-print').evaluateAll(es=>es.some(el=>el.getClientRects().length));
 await page.pdf({path:path.join(output,section+'.pdf'),format:'A4',landscape:true,preferCSSPageSize:true,printBackground:true});
 fs.writeFileSync(path.join(output,section+'-expected.json'),JSON.stringify({synthetic:true,values:expected.map(s=>s.trim()).filter(Boolean)},null,2));
 records.push({section,...metrics,buttonsVisible,pdf:section+'.pdf',expectedValues:expected.filter(s=>s.trim()).length});
 await page.emulateMedia({media:'screen'});
}
fs.writeFileSync(path.join(output,'browser-report.json'),JSON.stringify({records},null,2));console.log(JSON.stringify({documents:records.length,geometryFailures:records.reduce((n,r)=>n+r.failures.length,0),visiblePrintToolbars:records.filter(r=>r.buttonsVisible).length,output}));
if(records.some(r=>r.failures.length||r.buttonsVisible))process.exitCode=1;
}finally{await browser.close();}})().catch(error=>{console.error(error.message);process.exitCode=1;});
