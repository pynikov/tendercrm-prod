const {chromium}=require('@playwright/test');
const fs=require('node:fs');const path=require('node:path');
const outputRoot=process.env.UX_OUTPUT_DIR?path.resolve(process.env.UX_OUTPUT_DIR):path.resolve(__dirname,'..','test-results','ux');
fs.mkdirSync(outputRoot,{recursive:true});
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
const users=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-users.json'),'utf8'));
const refs=JSON.parse(fs.readFileSync(path.join(__dirname,'.qa-ux-records.json'),'utf8'));
let browser;
(async()=>{
 browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
 const context=await browser.newContext({viewport:{width:1123,height:794}});const page=await context.newPage();
 await page.goto(base+'/login.php');
 await page.locator('#login').fill(users.qa_admin.username);await page.locator('#password').fill(users.qa_admin.password);
 await Promise.all([page.waitForURL('**/index.php'),page.getByRole('button',{name:'Войти в систему'}).click()]);
 const work=path.join(outputRoot,'print-pdfs');fs.mkdirSync(work,{recursive:true});
 const results=[];
 for(const [section,key] of [['customers','customer'],['executors','employee'],['responsible_persons','responsible_persons'],['tenders','tender']]){
  await page.goto(`${base}/${section}/card_print.php?id=${refs[key]}`);
  await page.emulateMedia({media:'print'});
  const toolbarVisible=await page.locator('.no-print').isVisible();
  const pdf=await page.pdf({preferCSSPageSize:true,landscape:true,printBackground:true});
  fs.writeFileSync(path.join(work,section+'.pdf'),pdf);
  const text=pdf.toString('latin1');const pages=(text.match(/\/Type \/Page\b/g)||[]).length;
  const mediaBox=text.match(/\/MediaBox\s*\[\s*0\s+0\s+([\d.]+)\s+([\d.]+)\s*\]/);
  const landscape=mediaBox&&Number(mediaBox[1])>Number(mediaBox[2]);
  const passed=!toolbarVisible&&pdf.subarray(0,5).toString()==='%PDF-'&&pages>=1&&Boolean(landscape);
  results.push({section,pages,landscape,toolbarVisible,passed,bytes:pdf.length});
 }
 const output=path.join(outputRoot,'ux-print-results.json');fs.writeFileSync(output,JSON.stringify({browser:'Microsoft Edge headless',results},null,2));
 console.log(JSON.stringify({documents:results.length,passed:results.filter(r=>r.passed).length,results}));
 if(results.some(r=>!r.passed))process.exitCode=1;
})().catch(error=>{console.error(error.message);process.exitCode=1;}).finally(async()=>{if(browser)await browser.close();});
