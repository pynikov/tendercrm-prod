const {test,expect}=require('@playwright/test');const fs=require('fs');const path=require('path');
const {session,db}=require('./helpers');const {payload,keys,create,baseline,archiveRecord,purgeFixtures}=require('./fixtures');
const refs=()=>JSON.parse(fs.readFileSync(path.join(__dirname,'../.qa-records.json'),'utf8'));
test.describe('Business records and database invariants',()=>{
 for(const section of ['customers','executors','responsible_persons','tenders','contracts','bank_guarantees','commercial_offers']){
  test(`${section}: create, revision edit, reload, archive and duplicate/not-found validation`,async({playwright})=>{
   const {api,csrf}=await session(playwright);const data=payload(section,refs());const record=await create(api,csrf,section,data);
   const invalid={...data,[keys[section]]:''};expect((await api.post(`/${section}/create.php`,{form:{...invalid,csrf_token:csrf},maxRedirects:0})).status()).toBe(422);
   const edited={...data,primechanie:'Обновлено <script>alert(1)</script>'};
   expect((await api.post(`/${section}/edit.php?id=${record.id}`,{form:{...edited,_revision:String(record.revision),csrf_token:csrf},maxRedirects:0})).status()).toBe(303);
   expect(db(`SELECT primechanie FROM ${section} WHERE id=?`,[record.id]).rows[0].primechanie).toBe(edited.primechanie);
   const list=await api.get(`/${section}/index.php`);expect(list.status()).toBe(200);expect(await list.text()).not.toContain('<script>alert(1)</script>');
   for(const p of [`/${section}/edit.php?id=99999999`,`/${section}/edit.php?id=1abc`])expect([400,404]).toContain((await api.get(p,{maxRedirects:0})).status());
   if(section==='executors')expect(db('SELECT id FROM users WHERE executor_id=?',[record.id]).rows).toHaveLength(0);
   expect((await archiveRecord(api,csrf,section,record.id)).status()).toBe(303);
   const archived=db(`SELECT * FROM ${section} WHERE id=?`,[record.id]).rows[0];expect(archived.archived_at).toBeTruthy();expect(archived.id).toBe(record.id);expect(Number(archived.revision)).toBe(Number(record.revision)+2);
   expect((await api.get(`/${section}/card.php?id=${record.id}`)).status()).toBe(200);purgeFixtures([[section,record.id]]);await api.dispose();
  });
 }
 test('reversed/impossible dates, negative/overflow money, invalid relations and duplicate identifiers are rejected',async({playwright})=>{
  const {api,csrf}=await session(playwright);
  for(const [section,field,value] of [['contracts','data_okonchaniya','2025-01-01'],['contracts','data_nachala','2026-02-31'],['contracts','stoimost_dogovora','-1'],['contracts','stoimost_dogovora','1e20'],['contracts','customer_id','99999999'],['tenders','ssylka_na_istochnik','javascript:alert(1)'],['bank_guarantees','srok_okonchaniya','2020-01-01'],['commercial_offers','data_otveta','2020-01-01'],['customers','email','invalid'],['customers','inn','123']]){
   const data={...payload(section,refs()),[field]:value};expect((await api.post(`/${section}/create.php`,{form:{...data,csrf_token:csrf},maxRedirects:0})).status(),`${section}.${field}`).toBe(422);
  }
  const existing=db('SELECT * FROM customers WHERE id=?',[refs().customer]).rows[0];const dupe={...payload('customers'),inn:existing.inn};expect([409,422]).toContain((await api.post('/customers/create.php',{form:{...dupe,csrf_token:csrf},maxRedirects:0})).status());await api.dispose();
 });
 test('archiving linked parents preserves the entire business chain',async({playwright})=>{
  const {api,csrf}=await session(playwright);const records=[];
  try{const ref=await baseline(api,csrf);records.push(['customers',ref.customer],['executors',ref.employee],['tenders',ref.tender]);const bg=await create(api,csrf,'bank_guarantees',payload('bank_guarantees',ref));records.push(['bank_guarantees',bg.id]);
   for(const [module,id]of records.slice(0,3)){expect((await archiveRecord(api,csrf,module,id)).status()).toBe(303);expect(db(`SELECT archived_at FROM ${module} WHERE id=?`,[id]).rows[0].archived_at).toBeTruthy();}
   const preserved=db('SELECT customer_id,tender_id FROM bank_guarantees WHERE id=?',[bg.id]).rows[0];expect(preserved).toMatchObject({customer_id:ref.customer,tender_id:ref.tender});expect((await api.get('/bank_guarantees/card.php?id='+bg.id)).status()).toBe(200);
  }finally{purgeFixtures(records);await api.dispose();}
 });
 test('an employee profile receives an account only on an explicit administrator grant',async({playwright})=>{
  const {api,csrf}=await session(playwright),records=[];const username='qa_explicit_'+Date.now();
  try{const data={...payload('executors'),grant_access:'1',account_username:username,account_password:'Explicit-test-password!',account_password_confirm:'Explicit-test-password!'};const employee=await create(api,csrf,'executors',data);records.push(['executors',employee.id]);const user=db('SELECT username,access_tenders,access_customers,access_executors,access_contracts,access_bank_guarantees,access_commercial_offers FROM users WHERE executor_id=?',[employee.id]).rows;expect(user).toHaveLength(1);expect(user[0].username).toBe(username);for(const [key,value]of Object.entries(user[0]))if(key.startsWith('access_'))expect(Number(value)).toBe(0);expect(employee.login_ispolnitelya).toBeNull();expect(employee.parol_ispolnitelya).toBeNull();}
  finally{purgeFixtures(records);await api.dispose();}
 });
 test('searches and pagination tolerate empty results, special characters and extreme page numbers',async({playwright})=>{
  const {api}=await session(playwright);for(const section of ['customers','executors','responsible_persons','tenders','contracts','bank_guarantees','commercial_offers']){for(const query of ['?page=-2&per_page=0','?page=99999999&per_page=999999','?search=%27%20OR%201%3D1--','?search=nonexistent_QA_000000']){const r=await api.get(`/${section}/index.php${query}`);expect(r.status()).toBe(200);expect(await r.text()).not.toMatch(/SQLSTATE|Fatal error|Warning:|Показано записей\s+1\s*-\s*0/);}}await api.dispose();
 });
});
