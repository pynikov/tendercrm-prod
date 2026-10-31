const {test,expect}=require('@playwright/test');
const {session,db}=require('./helpers');const {payload,create,archiveRecord,purgeFixtures}=require('./fixtures');

test('tender customer cannot change or be cleared while guarantees exist, and retains historical consistency when a guarantee is archived',async({playwright})=>{
 test.setTimeout(150000);const admin=await session(playwright);const records=[];let tender,guarantee;
 try{
  const first=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',first.id]);
  const second=await create(admin.api,admin.csrf,'customers',payload('customers'));records.push(['customers',second.id]);
  const data=payload('tenders',{customer:first.id,employee:''});tender=await create(admin.api,admin.csrf,'tenders',data);records.push(['tenders',tender.id]);
  guarantee=await create(admin.api,admin.csrf,'bank_guarantees',payload('bank_guarantees',{customer:first.id,tender:tender.id}));records.push(['bank_guarantees',guarantee.id]);
  const beforeTender=db('SELECT * FROM tenders WHERE id=?',[tender.id]).rows[0];const beforeGuarantee=db('SELECT * FROM bank_guarantees WHERE id=?',[guarantee.id]).rows[0];
  for(const customer of [String(second.id),'']){
   const result=await admin.api.post('/tenders/edit.php?id='+tender.id,{form:{...data,_revision:String(tender.revision),customers_id:customer,primechanie:'This invalid edit must not be saved',csrf_token:admin.csrf},maxRedirects:0});
   expect(result.status()).toBe(422);const html=await result.text();expect(html.includes('Нельзя изменить заказчика')).toBe(true);expect(html.includes('customers_id')).toBe(true);
   expect(db('SELECT * FROM tenders WHERE id=?',[tender.id]).rows[0]).toEqual(beforeTender);expect(db('SELECT * FROM bank_guarantees WHERE id=?',[guarantee.id]).rows[0]).toEqual(beforeGuarantee);
  }
  // An ordinary edit that preserves the customer remains available.
  const unchanged=await admin.api.post('/tenders/edit.php?id='+tender.id,{form:{...data,_revision:String(tender.revision),customers_id:'000'+first.id,primechanie:'Valid edit, same customer',csrf_token:admin.csrf},maxRedirects:0});expect(unchanged.status()).toBe(303);
  expect(Number(db('SELECT customers_id FROM tenders WHERE id=?',[tender.id]).rows[0].customers_id)).toBe(first.id);
  expect(db('SELECT * FROM bank_guarantees WHERE id=?',[guarantee.id]).rows[0]).toEqual(beforeGuarantee);
  expect((await archiveRecord(admin.api,admin.csrf,'bank_guarantees',guarantee.id)).status()).toBe(303);
  expect(db('SELECT archived_at FROM bank_guarantees WHERE id=?',[guarantee.id]).rows[0].archived_at).toBeTruthy();
  const revision=db('SELECT revision FROM tenders WHERE id=?',[tender.id]).rows[0].revision;
  const protectedEdit=await admin.api.post('/tenders/edit.php?id='+tender.id,{form:{...data,_revision:String(revision),customers_id:String(second.id),csrf_token:admin.csrf},maxRedirects:0});expect(protectedEdit.status()).toBe(422);expect(Number(db('SELECT customers_id FROM tenders WHERE id=?',[tender.id]).rows[0].customers_id)).toBe(first.id);
  const independentData=payload('tenders',{customer:first.id});const independent=await create(admin.api,admin.csrf,'tenders',independentData);records.push(['tenders',independent.id]);const next={...independentData,_revision:String(independent.revision),customers_id:String(second.id),csrf_token:admin.csrf};expect((await admin.api.post('/tenders/edit.php?id='+independent.id,{form:next,maxRedirects:0})).status()).toBe(303);expect(Number(db('SELECT customers_id FROM tenders WHERE id=?',[independent.id]).rows[0].customers_id)).toBe(second.id);
 }finally{
  purgeFixtures(records);
  await admin.api.dispose();
 }
});
