// Local QA only: SELECT expectations + login POST + registry GET, no fixtures/writes.
const {request,expect}=require('@playwright/test');
const {session,db}=require('./e2e/helpers');
const fs=require('node:fs'),path=require('node:path');
const base=process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107';
if(!['127.0.0.1','localhost'].includes(new URL(base).hostname))throw Error('Local synthetic QA only');
const sections=['tenders','customers','executors','contracts','bank_guarantees','commercial_offers','responsible_persons'];
const decode=value=>value.replace(/&amp;|&#0*38;|&#x0*26;/gi,'&').replace(/&quot;/g,'"').replace(/&#0*39;|&apos;/g,"'");
function links(html){return [...html.matchAll(/<a\b([^>]*?)\bhref="([^"]*)"([^>]*)>/gi)].map(m=>({url:new URL(decode(m[2]),base),attributes:m[1]+' '+m[3]}));}
function recordIds(html,section){
 // A record may link to its card from both its name and its action button.
 // Count rows, not links; never globally deduplicate IDs (that masks SQL bugs).
 const tables=[...html.matchAll(/<table\b([^>]*)>([\s\S]*?)<\/table>/gi)].filter(match=>new RegExp('\\bdata-module="'+section+'"').test(match[1]));
 expect(tables.length,section+' registry table').toBe(1);
 const body=tables[0][2].match(/<tbody\b[^>]*>([\s\S]*?)<\/tbody>/i);expect(body).toBeTruthy();
 const ids=[];
 for(const row of body[1].matchAll(/<tr\b[^>]*>([\s\S]*?)<\/tr>/gi)){
  const link=links(row[1]).find(link=>link.url.pathname===`/${section}/card.php`);
  if(!link){expect(row[1],section+' only empty placeholder may lack record link').toMatch(/\bcolspan\s*=/);continue;}
  const id=link.url.searchParams.get('id');expect(id).toMatch(/^[1-9]\d*$/);ids.push(Number(id));
 }
 return ids;
}
function expected(section,query={}){
 if(!sections.includes(section))throw Error('Unknown constant registry');
 const where=['r.archived_at IS '+(query.archived==='1'?'NOT ':'')+'NULL'],params=[];
 if(['active','draft'].includes(query.state)){where.push('r.record_state=?');params.push(query.state);}
 const filters={executors:{fio:'fio_ispolnitelya'},bank_guarantees:{reestr:'reestr_nomer'},commercial_offers:{primechanie:'primechanie'}};
 for(const [key,column]of Object.entries(filters[section]||{}))if(query[key]!==undefined){where.push(`r.${column} LIKE ?`);params.push('%'+query[key]+'%');}
 for(const key of ({contracts:['tender_id','commercial_offer_id'],commercial_offers:['tender_id'],bank_guarantees:['tender_id','contract_id']}[section]||[]))if(query[key]!==undefined){where.push(`r.${key}=?`);params.push(query[key]);}
 // Default lists include both active and draft records; state=active is explicit.
 const order=section==='tenders'?'(CASE WHEN r.data_okonchaniya_podachi_zayavok < NOW() THEN 1 ELSE 0 END), r.data_okonchaniya_podachi_zayavok, r.id':section==='contracts'?'r.data_nachala DESC, r.id ASC':'r.id ASC';
 return db(`SELECT r.id FROM ${section} r WHERE ${where.join(' AND ')} ORDER BY ${order}`,params).rows.map(row=>Number(row.id));
}
const href=(section,query)=>`/${section}/index.php?`+new URLSearchParams(query);
function assertPage(html,section,all,size,page){
 const lastPage=Math.max(1,Math.ceil(all.length/size));page=Math.min(Math.max(1,page),lastPage);
 const slice=all.slice((page-1)*size,page*size),actual=recordIds(html,section);
 expect(actual,section+' exact page '+page).toEqual(slice);expect(actual.length).toBeLessThanOrEqual(size);
 expect(new Set(actual).size).toBe(actual.length);
 expect(html).toContain(`Показано записей ${all.length?(page-1)*size+1:0}–${Math.min(page*size,all.length)} из ${all.length}`);
 expect(html).toMatch(new RegExp('<option value="'+size+'"\\s+selected'));
 expect(html).not.toMatch(/Warning:|Fatal error|SQLSTATE/);
 return actual;
}
function parserSelfTest(){
 const row='<tr class="registry-row"><td><a href="/executors/card.php?return_to=%2Fexecutors%2Findex.php%3Fpage%3D2%26state%3Dactive&amp;id=17">Profile</a></td><td><a href="/executors/card.php?id=17&amp;return_to=x">View</a><a href="/executors/edit.php?id=17">Edit</a><a href="/customers/card.php?id=18">Customer</a></td></tr>';
 const table=rows=>'<a href="/executors/card.php?id=99">Outside table</a><table data-module="executors"><thead><tr><th>Name</th></tr></thead><tbody>'+rows+'</tbody></table>';
 expect(recordIds(table(row),'executors')).toEqual([17]);
 const duplicated=table(row+row);expect(recordIds(duplicated,'executors')).toEqual([17,17]);
 expect(()=>assertPage(duplicated,'executors',[17],25,1)).toThrow();
 expect(recordIds(table('<tr><td colspan="8">Empty</td></tr>'),'executors')).toEqual([]);
}
parserSelfTest();
if(process.env.TENDERCRM_PAGINATION_PARSER_ONLY==='1')console.log('Pagination row parser PASS: duplicate links collapse within row; duplicate rows remain detectable; no DB/HTTP.');
else (async()=>{
 const admin=await session({request}),checks=[];
 const get=async url=>{const r=await admin.api.get(url);expect(r.status(),url).toBe(200);return r.text();};
 async function walk(section,query,size,all){
  const seen=[],pages=Math.max(1,Math.ceil(all.length/size));
  for(let page=1;page<=pages;page++){
   const html=await get(href(section,{...query,per_page:String(size),page:String(page)}));seen.push(...assertPage(html,section,all,size,page));
   for(const [label,target]of [['Следующая страница',page<pages?page+1:null],['Последняя страница',page<pages?pages:null]]){
    const link=links(html).find(link=>link.attributes.includes('aria-label="'+label+'"'));
    if(target===null){expect(link).toBeUndefined();continue;}
    expect(link).toBeTruthy();expect(link.url.pathname).toBe(`/${section}/index.php`);expect(link.url.searchParams.get('page')).toBe(String(target));expect(link.url.searchParams.get('per_page')).toBe(String(size));
    for(const [key,value]of Object.entries(query))expect(link.url.searchParams.get(key),key+' preserved').toBe(String(value));
   }
  }
  expect(seen).toEqual(all);expect(new Set(seen).size).toBe(all.length);return pages;
 }
 try{
  for(const section of sections){
   const all=expected(section),pages10=await walk(section,{},10,all),pages25=await walk(section,{},25,all);
   for(const query of [{state:'active'},{state:'draft'},{archived:'1'}]){
    const ids=expected(section,query);const h=await get(href(section,{...query,per_page:'25',page:'999999'}));assertPage(h,section,ids,25,999999);
   }
   for(const value of ['50','100','200','0','bad'])assertPage(await get(href(section,{per_page:value})),section,all,25,1);
   for(const [value,page]of [['-2',1],['bad',1],['999999',999999],['999999999999999999999999999999999999',1]])assertPage(await get(href(section,{per_page:'25',page:value})),section,all,25,page);
   for(const query of ['per_page[]=25','page[]=2','state[]=active','archived[]=1','return_to[]=x','date_field=not_a_field','date_field=created_at&date_from=2026-02-30']){
    const r=await admin.api.get(`/${section}/index.php?${query}`);expect(r.status(),section+' '+query).toBe(400);
   }
   checks.push({section,rows:all.length,pages10,pages25,allPageIdsExact:true,noHolesOrDuplicates:true,stateAndArchiveScope:true,nextLastAndFilterPreserved:true,obsoleteAndInvalidCapped:true,malformed400:true});
  }
  for(const [section,param]of [['executors','fio'],['bank_guarantees','reestr'],['commercial_offers','primechanie']]){
   const query={[param]:'0'},ids=expected(section,query);await walk(section,query,10,ids);assertPage(await get(href(section,{...query,per_page:'25'})),section,ids,25,1);checks.push({section,zeroFilter:param,matchingRows:ids.length,exactIds:true});
  }
  // Employee login filters now refer to users.username, never legacy profile login.
  const employeeIds=db('SELECT e.id FROM executors e LEFT JOIN users u ON u.executor_id=e.id WHERE e.archived_at IS NULL AND u.username LIKE ? ORDER BY e.id',['%0%']).rows.map(row=>Number(row.id));
  assertPage(await get(href('executors',{login:'0',per_page:'25'})),'executors',employeeIds,25,1);checks.push({section:'executors',accountUsernameFilter:true,matchingRows:employeeIds.length});
  for(const [section,keys]of Object.entries({contracts:['tender_id','commercial_offer_id'],commercial_offers:['tender_id'],bank_guarantees:['tender_id','contract_id']}))for(const key of keys){
   const sample=db(`SELECT ${key} AS id FROM ${section} WHERE archived_at IS NULL AND ${key} IS NOT NULL ORDER BY id LIMIT 1`).rows[0];
   if(sample){const query={[key]:String(sample.id)},all=expected(section,query);await walk(section,query,10,all);checks.push({section,relationFilter:key,matchingRows:all.length,exactIds:true});}
   else checks.push({section,relationFilter:key,status:'not_exercised_no_existing_link'});
   for(const value of ['-1','bad'])expect((await admin.api.get(href(section,{[key]:value}))).status()).toBe(400);
  }
  const missing=Number(db('SELECT COALESCE(MAX(id),0)+1 AS id FROM customers').rows[0].id);
  expect((await admin.api.get(href('responsible_persons',{customer_id:String(missing)}))).status()).toBe(404);
  for(const value of ['0','-1','bad'])expect((await admin.api.get(href('responsible_persons',{customer_id:value}))).status()).toBe(400);
  const report={status:'passed',dataMutations:false,authLoginOnly:true,seeding:false,scope:'Existing local QA only; default unarchived includes active+draft',checks};
  const output=process.env.TENDERCRM_PAGINATION_REPORT||'test-results/pagination-cap25/local-qa.json';fs.mkdirSync(path.dirname(output),{recursive:true});fs.writeFileSync(output,JSON.stringify(report,null,2));console.log(JSON.stringify(report,null,2));
 }finally{await admin.api.dispose();}
})().catch(error=>{console.error(error.message);process.exitCode=1;});
