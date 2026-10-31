// Native Chromium accessibility-tree evidence for adaptive table cards.
// No theme switches, no writes, only the long synthetic QA records.
const {chromium}=require('@playwright/test');const fs=require('node:fs');const path=require('node:path');
const root=path.resolve(__dirname,'..');const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['127.0.0.1','localhost'].includes(new URL(base).hostname))throw Error('Local QA only');
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const ids=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-visual-records.json'),'utf8')).refs;
const out=path.resolve(process.env.UX_OUTPUT_DIR||path.join(root,'test-results','visual-accessibility'));fs.mkdirSync(out,{recursive:true});
const filters={customers:'filter_name=СИНТЕТИЧЕСКОЕ',executors:'fio=СИНТЕТИЧЕСКИЙ',responsible_persons:'customer_id='+ids.customer,tenders:'filter_obekt=СИНТЕТИЧЕСКАЯ&show_all_months=1',contracts:'filter_predmet=СИНТЕТИЧЕСКИЙ',bank_guarantees:'bank=СИНТЕТИЧЕСКИЙ',commercial_offers:'tema=СИНТЕТИЧЕСКОЕ'};
(async()=>{const browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});const records=[];
try{const page=await browser.newPage();page.setDefaultNavigationTimeout(60000);
await page.goto(base+'/login.php',{waitUntil:'domcontentloaded'});await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
await Promise.all([page.waitForURL('**/index.php',{waitUntil:'domcontentloaded'}),page.getByRole('button',{name:'Войти в систему'}).click()]);
const cdp=await page.context().newCDPSession(page);await cdp.send('Accessibility.enable');
for(const width of (process.env.UX_WIDTHS||'320,1440').split(',').map(Number)){
await page.setViewportSize({width,height:900});
for(const [section,filter] of Object.entries(filters)){
 const response=await page.goto(base+'/'+section+'/index.php?'+filter+'&per_page=100',{waitUntil:'domcontentloaded'});await page.waitForTimeout(150);
 const table=page.locator('table.crm-table').first();
 const geometry=await table.evaluate(el=>({classes:el.className,display:getComputedStyle(el).display,bodyCells:[...el.querySelectorAll('tbody td,tbody th')].filter(c=>c.getClientRects().length).length,missingLabels:[...el.querySelectorAll('tbody td,tbody th')].filter(c=>c.getClientRects().length&&getComputedStyle(c).display!=='table-cell'&&!c.dataset.label).length,hiddenCells:[...el.querySelectorAll('tbody td,tbody th')].filter(c=>!c.getClientRects().length).length}));
 const snapshot=await table.ariaSnapshot();fs.writeFileSync(path.join(out,`${width}-${section}.aria.txt`),snapshot);
 const {nodes}=await cdp.send('Accessibility.getFullAXTree');const active=nodes.filter(n=>!n.ignored);
 const roleCounts=Object.fromEntries([...new Set(active.map(n=>n.role?.value))].map(role=>[role,active.filter(n=>n.role?.value===role).length]));
 const tableNode=active.find(n=>n.role?.value==='table');
 const byId=new Map(nodes.map(n=>[n.nodeId,n]));const descendants=[];
 const walk=id=>{const n=byId.get(id);if(!n)return;if(!n.ignored)descendants.push(n);for(const child of n.childIds||[])walk(child);};
 if(tableNode)walk(tableNode.nodeId);
 const nativeCells=descendants.filter(n=>['cell','rowheader'].includes(n.role?.value));
 const result={section,width,status:response.status(),...geometry,nativeRoleCounts:roleCounts,tableFound:!!tableNode,nativeBodyCells:nativeCells.length,emptyNativeCellNames:nativeCells.filter(n=>!n.name?.value?.trim()).length};
 result.passed=response.status()===200&&!!tableNode&&nativeCells.length>=geometry.bodyCells&&geometry.hiddenCells===0&&geometry.missingLabels===0;
 records.push(result);fs.writeFileSync(path.join(out,'report.json'),JSON.stringify({records},null,2));
}
}
console.log(JSON.stringify({checks:records.length,passed:records.filter(r=>r.passed).length,failures:records.filter(r=>!r.passed),output:out}));
if(records.some(r=>!r.passed))process.exitCode=1;
}finally{await browser.close();}})().catch(error=>{console.error(error.message);process.exitCode=1;});
