// Standalone real-browser regression. PHP renders the actual inline handlers;
// intercepted loopback pages require no server, database, credentials or themes.
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const crypto=require('node:crypto');
const {execFileSync}=require('node:child_process');
const {chromium}=require('@playwright/test');
const root=path.resolve(__dirname,'..');
const origin='http://127.0.0.1:18769';
const filter='ДЕМО "Северный контур" & поставка';
const php="require getcwd().'/pagination.php';$_GET=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);$page=(int)($_GET['page']??1);$size=(int)($_GET['per_page']??25);$ids=range(1,151);if(($_GET['filter_fixture']??'')==='odd')$ids=array_values(array_filter($ids,fn($id)=>$id%2));if(($_GET['filter_fixture']??'')==='empty')$ids=[];$size=paginationPerPage($size);$page=min(paginationPage($page),max(1,(int)ceil(count($ids)/$size)));echo '<ol data-fixture-ids>';foreach(array_slice($ids,($page-1)*$size,$size) as $id)echo '<li data-id=\"'.$id.'\">'.$id.'</li>';echo '</ol>';renderPagination($page,999,count($ids),$size);renderPagination($page,999,count($ids),$size);";
function rendered(query,legacy){
 let html=execFileSync('php',['-r',php],{cwd:root,input:JSON.stringify(query),encoding:'utf8',timeout:10000});
 if(legacy){
  const prior=html;
  // Reproduce only the former unqualified constructor in memory. App stays intact.
  html=html.replaceAll('new window.URL(window.location.href)','new URL(location.href)');
  assert.notEqual(html,prior,'Regression specimen must use the actual rendered handler');
 }
 return '<!doctype html><html lang="ru"><meta charset="utf-8"><title>Pagination regression</title><body><main>'+html+'</main></body></html>';
}
(async()=>{
 const browser=await chromium.launch({channel:process.env.TENDERCRM_BROWSER_CHANNEL||'msedge',headless:true});
 const report={engine:'Edge',database:false,server:false,source:'pagination.php::renderPagination',results:[]};
 try{
  for(const legacy of [true,false]){
   const page=await browser.newPage();const errors=[];page.on('pageerror',error=>errors.push(error.message));
   await page.route(origin+'/**',route=>{
    const url=new URL(route.request().url());
    return route.fulfill({contentType:'text/html; charset=utf-8',body:rendered(Object.fromEntries(url.searchParams),legacy)});
   });
   const start=new URL('/registry.php',origin);start.search=new URLSearchParams({filter_name:filter,filter_inn:'0',sort_by:'price_desc',per_page:'25',page:'1',users_page:'3',dict_page_a:'4',dict_page_b:'2',backups_page:'3'}).toString();
   await page.goto(start.href);
   await Promise.all([page.waitForURL(url=>url.searchParams.get('page')==='2'),page.getByRole('link',{name:'Следующая страница',exact:true}).last().click()]);
   assert.equal(new URL(page.url()).searchParams.get('filter_name'),filter);
   assert.equal(await page.locator('.pagination-info').last().textContent(),'Показано записей 26–50 из 151');
   const before=page.url();
   if(legacy){
    const failure=page.waitForEvent('pageerror');
    await page.locator('.per-page-select').last().selectOption('10');
    const error=await failure;
    assert.match(error.message,/URL.*not a constructor/i,'Old handler must reproduce the production scope error');
    assert.equal(page.url(),before,'Broken old constructor must not navigate');
    report.results.push({legacy:true,expectedFailureObserved:true,constructorError:true});
   }else{
    await Promise.all([page.waitForURL(url=>url.searchParams.get('per_page')==='10'&&url.searchParams.get('page')==='1'),page.locator('.per-page-select').last().selectOption('10')]);
    const after=new URL(page.url());
    assert.equal(after.searchParams.get('filter_name'),filter);
    assert.equal(after.searchParams.get('filter_inn'),'0');
    assert.equal(after.searchParams.get('sort_by'),'price_desc');
    assert.equal(after.pathname,'/registry.php');
    for(const key of ['users_page','dict_page_a','dict_page_b','backups_page'])assert.equal(after.searchParams.get(key),'1','Global page size resets '+key);
    assert.equal(await page.locator('.per-page-select').last().inputValue(),'10');
    assert.equal(await page.locator('.pagination-info').last().textContent(),'Показано записей 1–10 из 151');
    assert.deepEqual(errors,[],'Fixed actual inline handler must produce no browser errors');
    report.results.push({legacy:false,passed:true,pageTwoToPageOne:true,perPage10:true,unicodeFilterAndZeroAndSortPreserved:true,jsErrors:0});
   }
   await page.close();
  }
  const page=await browser.newPage();const fixtureErrors=[];page.on('pageerror',e=>fixtureErrors.push(e.message));
  await page.route(origin+'/**',route=>{const url=new URL(route.request().url());return route.fulfill({contentType:'text/html; charset=utf-8',body:rendered(Object.fromEntries(url.searchParams),false)});});
  for(const [size,kind]of [[25,'all'],[10,'odd']]){
   const expected=Array.from({length:151},(_,i)=>i+1).filter(id=>kind!=='odd'||id%2);const union=[];
   await page.goto(origin+'/registry.php?'+new URLSearchParams({per_page:String(size),filter_fixture:kind,filter_name:filter,filter_inn:'0'}));
   for(let n=1;n<=Math.ceil(expected.length/size);n++){
    const ids=await page.locator('[data-fixture-ids] li').evaluateAll(els=>els.map(el=>Number(el.dataset.id)));assert.deepEqual(ids,expected.slice((n-1)*size,n*size));assert.ok(ids.length<=25);union.push(...ids);
    if(n<Math.ceil(expected.length/size))await Promise.all([page.waitForURL(u=>u.searchParams.get('page')===String(n+1)),page.getByRole('link',{name:'Следующая страница',exact:true}).last().click()]);
    assert.equal(new URL(page.url()).searchParams.get('filter_name'),filter);assert.equal(new URL(page.url()).searchParams.get('filter_fixture'),kind);
   }
   assert.deepEqual(union,expected);assert.equal(new Set(union).size,expected.length);
   await page.goto(origin+'/registry.php?per_page='+size+'&page=999999&filter_fixture='+kind);assert.deepEqual(await page.locator('[data-fixture-ids] li').evaluateAll(els=>els.map(el=>Number(el.dataset.id))),expected.slice(Math.floor((expected.length-1)/size)*size));
   report.results.push({fixture:kind,size,total:expected.length,allPageIdsExact:true,filteredLinksPreserved:true,outOfRangeLast:true});
  }
  await page.goto(origin+'/registry.php?per_page=200&page=-3&filter_fixture=empty');assert.equal(await page.locator('[data-fixture-ids] li').count(),0);assert.equal(await page.locator('.pagination-info').last().textContent(),'Показано записей 0–0 из 0');assert.equal(await page.getByRole('link',{name:'Следующая страница',exact:true}).count(),0);assert.deepEqual(fixtureErrors,[]);await page.close();
  report.status='passed';
  report.sourceSha256=crypto.createHash('sha256').update(fs.readFileSync(path.join(root,'pagination.php'))).digest('hex');
  const output=path.join(root,'test-results/pagination-browser');fs.mkdirSync(output,{recursive:true});fs.writeFileSync(path.join(output,'report.json'),JSON.stringify(report,null,2));
  console.log(JSON.stringify(report));
 }finally{await browser.close();}
})().catch(error=>{console.error(error.message);process.exitCode=1;});
