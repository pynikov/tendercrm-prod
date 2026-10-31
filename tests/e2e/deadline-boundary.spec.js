const {test,expect}=require('@playwright/test');
const {db,session,loginPage}=require('./helpers');
const {payload,create,purgeFixtures}=require('./fixtures');
const fs=require('node:fs'),path=require('node:path');

test('today-past and today-future tender deadlines are disjoint and dashboard counts match their GET lists',async({page,playwright})=>{
 const clock=db("SELECT DATE_FORMAT(CURRENT_DATE,'%Y-%m-%d') today,DATE_FORMAT(DATE_ADD(CURRENT_DATE,INTERVAL 1 DAY),'%Y-%m-%d') tomorrow,TIME_TO_SEC(CURRENT_TIME) seconds").rows[0];
 test.skip(Number(clock.seconds)<10||Number(clock.seconds)>86385,'A stable past and future timestamp cannot both be created on the same day at the midnight boundary.');
 const admin=await session(playwright),records=[],refs=JSON.parse(fs.readFileSync(path.join(__dirname,'../.qa-records.json'),'utf8')),prefix='QA-DEADLINE-'+Date.now();
 try{
  const common={...payload('tenders',refs),data_provedeniya_procedury_predlozheniy:clock.tomorrow+'T12:00',data_podvedeniya_itogov:clock.tomorrow};
  const past=await create(admin.api,admin.csrf,'tenders',{...common,nomer_procedury:prefix+'-past',data_okonchaniya_podachi_zayavok:clock.today+'T00:00'});records.push(['tenders',past.id]);
  const future=await create(admin.api,admin.csrf,'tenders',{...common,nomer_procedury:prefix+'-future',data_okonchaniya_podachi_zayavok:clock.today+'T23:59:59'});records.push(['tenders',future.id]);
  for(const [bucket,present,absent]of [['upcoming',future,past],['elapsed',past,future]]){
   const query=new URLSearchParams({date_field:'data_okonchaniya_podachi_zayavok',date_from:clock.today,date_to:clock.today,deadline_bucket:bucket,open_only:'1',state:'active',filter_nomer:prefix});
   const response=await admin.api.get('/tenders/index.php?'+query);expect(response.status()).toBe(200);const html=await response.text();expect(html).toContain(present.nomer_procedury);expect(html).not.toContain(absent.nomer_procedury);expect(html).toContain('name="deadline_bucket" value="'+bucket+'"');expect(html).toMatch(/Показано записей\s+1–1 из 1/);
  }
  expect((await admin.api.get('/tenders/index.php?deadline_bucket=arbitrary')).status()).toBe(400);
  expect((await admin.api.get('/tenders/index.php?date_field=created_at&deadline_bucket=elapsed')).status()).toBe(400);
  await loginPage(page);await page.goto('/index.php');const group=page.locator('.deadline-card').filter({has:page.getByRole('heading',{name:'Подачи заявок',exact:true})});
  for(const selector of ['.deadline-count a','.deadline-elapsed']){const link=group.locator(selector),href=await link.getAttribute('href'),count=Number((await link.innerText()).match(/\d+/)[0]);expect(new URL(href,process.env.TENDERCRM_TEST_URL).searchParams.get('deadline_bucket')).toBe(selector==='.deadline-elapsed'?'elapsed':'upcoming');await page.goto(new URL(href,process.env.TENDERCRM_TEST_URL).href);const text=await page.locator('.pagination-info').first().innerText();expect(Number(text.match(/из\s+(\d+)/)[1])).toBe(count);await page.goto('/index.php');}
 }finally{purgeFixtures(records);await admin.api.dispose();}
});
