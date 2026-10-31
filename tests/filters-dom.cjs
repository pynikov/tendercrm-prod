const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
const root=path.resolve(__dirname,'..');
const {chromium}=require('@playwright/test');
const code=fs.readFileSync(path.join(root,'assets/filters.js'),'utf8');
(async()=>{const browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
const report={syntheticCases:[],noNetworkOrDatabase:true};
try{
 const page=await browser.newPage();
 const markup='<style>.filters-form{display:flex!important}.filter-panel[hidden]{display:none!important}</style><main class="content"><div class="filters-form"><form method="get" class="filters-form-inner"><input name="filter_name" value=""><input name="filter_zero" value="0"><input name="filter_empty" value=""><select name="filter_period"><option value="2026-10">2026-10</option></select><input type="checkbox" name="show_all_months" value="1"><select name="sort_by"><option value="desc">desc</option></select><input type="hidden" name="per_page" value="100"><input name="csrf_token" value="token"><input name="filter_disabled" value="x" disabled><button type="submit">Apply</button></form></div><a id="after" href="#after">After</a></main>';
 await page.route('http://filter-test.local/**',r=>r.fulfill({contentType:'text/html',body:markup}));
 const cases=[['',0],['?filter_name=QA',1],['?filter_name=QA&filter_zero=0&filter_empty=&sort_by=desc&per_page=100&page=2&csrf_token=token&filter_disabled=x&unknown=x',2],['?filter_period=2026-10',1],['?filter_period=2026-10&show_all_months=1',0],['?filter_name=%20%20',1],['?filter_period=archived-dictionary-value',1]];
 for(const [query,count] of cases){
  await page.goto('http://filter-test.local/'+query);
  await page.evaluate(()=>{const q=new URLSearchParams(location.search);for(const el of document.querySelector('form').elements){if(q.has(el.name)&&!['submit','hidden'].includes(el.type)){if(el.type==='checkbox')el.checked=q.get(el.name)==='1';else el.value=q.get(el.name);}}if(q.get('show_all_months')==='1')document.querySelector('[name=filter_period]').disabled=true;window.submits=0;document.querySelector('form').addEventListener('submit',e=>{window.submits++;e.preventDefault();});});
  assert.equal(await page.locator('form').isVisible(),true,'No-JS form must stay visible');
  await page.addScriptTag({content:code});
  assert.equal(await page.locator('.filter-toggle').count(),1,'Nested selectors must not duplicate disclosures');
  const button=page.locator('.filter-toggle'),panel=page.locator('.filter-panel');
  assert.equal(await button.textContent(),count?'Фильтры · '+count:'Фильтры');
  assert.equal(await panel.isVisible(),false);assert.equal(await panel.getAttribute('inert'),'');
  await button.focus();await page.keyboard.press('Enter');assert.equal(await panel.isVisible(),true);assert.equal(await button.getAttribute('aria-expanded'),'true');
  await page.locator('[name=filter_name]').fill('UNSAVED DRAFT');
  await button.focus();await page.keyboard.press('Space');assert.equal(await panel.isVisible(),false);
  await page.locator('[name=filter_name]').evaluate(el=>el.focus());assert.equal(await page.locator('[name=filter_name]').evaluate(el=>document.activeElement===el),false);
  await button.click();assert.equal(await page.locator('[name=filter_name]').inputValue(),'UNSAVED DRAFT');
  await page.locator('[name=filter_name]').focus();await page.keyboard.press('Escape');assert.equal(await panel.isVisible(),false);assert.equal(await button.evaluate(el=>document.activeElement===el),true);
  assert.equal(await page.evaluate(()=>window.submits),0);assert.equal(await button.textContent(),count?'Фильтры · '+count:'Фильтры','Draft is not an applied filter');
  await page.addScriptTag({content:code});assert.equal(await page.locator('.filter-toggle').count(),1,'Enhancement must be idempotent');
  report.syntheticCases.push({queryFields:[...new URLSearchParams(query).keys()],expectedCount:count,passed:true});
 }
 await page.close();
 report.passed=true;
}finally{await browser.close();}
console.log(JSON.stringify({passed:report.passed,syntheticCases:report.syntheticCases.length,noNetworkOrDatabase:true}));
})().catch(e=>{console.error(e.message);process.exitCode=1;});
