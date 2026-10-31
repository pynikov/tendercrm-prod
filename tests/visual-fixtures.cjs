// Long, explicitly synthetic records for visual acceptance. Local isolated QA only.
const fs=require('node:fs');
const path=require('node:path');
const {request}=require('@playwright/test');
const {session,db}=require('./e2e/helpers');
const {payload,create}=require('./e2e/fixtures');
const file=path.join(__dirname,'.qa-visual-records.json');
const base=new URL(process.env.TENDERCRM_TEST_URL||'http://127.0.0.1:8107');
if(!['127.0.0.1','localhost'].includes(base.hostname))throw Error('Visual fixtures require local isolated QA');
const order=['bank_guarantees','commercial_offers','contracts','tenders','responsible_persons','executors','customers'];
(async()=>{
 const {api,csrf}=await session({request});
 try{
  if(process.argv.includes('--cleanup')){
   const manifest=JSON.parse(fs.readFileSync(file,'utf8'));
   if(!manifest.synthetic||manifest.base!==base.origin)throw Error('Wrong fixture manifest');
   for(const section of order)for(const id of [...manifest.ids[section]].reverse()){
    if(section==='executors')for(const account of db('SELECT id FROM users WHERE executor_id=?',[id]).rows){
     const drop=await api.post('/users/delete.php',{form:{id:String(account.id),csrf_token:csrf},maxRedirects:0});
     if(![303,404].includes(drop.status()))throw Error('Synthetic employee account cleanup failed '+drop.status());
    }
    const r=await api.post('/'+section+'/delete.php',{form:{id:String(id),csrf_token:csrf},maxRedirects:0});
    if(![303,404].includes(r.status()))throw Error('Fixture cleanup failed '+section+' '+r.status());
   }
   fs.unlinkSync(file);console.log(JSON.stringify({status:'cleaned',synthetic:true}));return;
  }
  if(fs.existsSync(file)){
   const manifest=JSON.parse(fs.readFileSync(file,'utf8'));
   if(!manifest.synthetic||manifest.base!==base.origin||!manifest.completed)throw Error('Incomplete or wrong fixture manifest: run --cleanup then retry');
   for(const section of order)for(const id of manifest.ids[section])if(!db('SELECT id FROM '+section+' WHERE id=?',[id]).rows.length)throw Error('Stale visual fixture '+section);
   if(process.argv.includes('--enrich')&&!manifest.extraBadgeFixtures){
    const types=db('SELECT name FROM dict_tip_zakupki WHERE is_active=1 ORDER BY sort_order,id').rows;
    const results=db('SELECT name FROM dict_rezultat WHERE is_active=1 ORDER BY sort_order,id').rows;
    for(let n=0;n<manifest.ids.tenders.length;n++){
     const record=db('SELECT * FROM tenders WHERE id=?',[manifest.ids.tenders[n]]).rows[0];
     const values=Object.fromEntries(Object.entries(record).map(([key,value])=>[key,value??'']));
     const response=await api.post('/tenders/edit.php?id='+record.id,{form:{...values,tip_zakupki:types[n%types.length].name,rezultat:results[n%results.length].name,csrf_token:csrf},maxRedirects:0});
     if(response.status()!==303)throw Error('Owned tender badge enrichment failed '+response.status());
    }
    const inactive=await create(api,csrf,'executors',{...payload('executors',manifest.refs,manifest.stamp+'inactive'),fio_ispolnitelya:'СИНТЕТИЧЕСКИЙ Неактивный Сотрудник Для Проверки Статуса',status:'Не работает',primechanie:'СИНТЕТИЧЕСКАЯ проверка неактивного статуса'});
    manifest.ids.executors.push(inactive.id);fs.writeFileSync(file,JSON.stringify(manifest,null,2));
    const noDocs=await create(api,csrf,'commercial_offers',{...payload('commercial_offers',manifest.refs,manifest.stamp+'nodocs'),tema_predlozheniya:'СИНТЕТИЧЕСКОЕ информационное предложение без документов для проверки статусов',tip_predlozheniya:'Информационное',rezultat:'Отклонено'});
    manifest.ids.commercial_offers.push(noDocs.id);manifest.extraBadgeFixtures=true;fs.writeFileSync(file,JSON.stringify(manifest,null,2));
   }
   console.log(JSON.stringify({status:'reused',counts:Object.fromEntries(order.map(s=>[s,manifest.ids[s].length]))}));return;
  }
  const stamp=String(Date.now());
  const ids=Object.fromEntries(order.map(s=>[s,[]]));const refs={};
  const manifest={synthetic:true,base:base.origin,created:new Date().toISOString(),ids,refs,stamp};
  const save=()=>fs.writeFileSync(file,JSON.stringify(manifest,null,2));save();
  const note='СИНТЕТИЧЕСКАЯ проверка длинного описания: необходимо согласовать поставку оборудования и техническую документацию с учебным подразделением. '+ 'НеразрывныйТестовыйТокен'.repeat(5);
  const doc={name:'СИНТЕТИЧЕСКИЙ_документ_для_проверки_переноса_очень_длинного_имени_файла_12345678901234567890.txt',mimeType:'text/plain',buffer:Buffer.from('Synthetic visual fixture. No real business data.\n')};
  async function add(section,overrides={},files={}){
   const record=await create(api,csrf,section,{...payload(section,refs,stamp+ids[section].length),...overrides},files);
   ids[section].push(record.id);save();return record;
  }
  refs.customer=(await add('customers',{
   polnoe_naimenovanie:'СИНТЕТИЧЕСКОЕ общество с ограниченной ответственностью «Учебный центр комплексных информационных систем и технического сопровождения государственных закупок»',
   yuridicheskiy_adres:'СИНТЕТИЧЕСКИЙ адрес: Учебная область, Демонстрационный район, город Примерный, улица Испытательная, дом 123, корпус 45, строение 67, помещение 890',
   fio_rukovoditelya:'СИНТЕТИЧЕСКИЙ Демонстрационный Тестовый Руководитель Подразделения',dolzhnost:'Заместитель генерального директора по учебным комплексным проектам',primechanie:note
  })).id;save();
  refs.employee=(await add('executors',{
   fio_ispolnitelya:'СИНТЕТИЧЕСКИЙ Демонстрационный Тестовый Специалист Подразделения',dolzhnost_ispolnitelya:'Старший специалист по сопровождению учебных закупочных процедур',primechanie:note
  })).id;save();
  refs.responsible_persons=(await add('responsible_persons',{fio_otvetstvennogo:'СИНТЕТИЧЕСКИЙ Тестовый Контакт Учебного Подразделения По Закупкам',dolzhnost:'Ответственный координатор согласования технической документации и финансовых условий',primechanie:note})).id;save();
  const statuses=db('SELECT name FROM dict_status_zayavki WHERE is_active=1 ORDER BY sort_order,id').rows;
  for(let n=0;n<statuses.length;n++){
   const tender=await add('tenders',{nomer_procedury:('9'+stamp+String(n).padStart(6,'0')).slice(-20),obekt_zakupki:'СИНТЕТИЧЕСКАЯ поставка, настройка и ввод в эксплуатацию комплекса учебного оборудования для распределенной информационной системы',nachalnaya_cena_kontrakta:n===0?'0':'123456789.99',status_zayavki:statuses[n].name,primechanie:note});
   if(!refs.tender){refs.tender=tender.id;save();}
  }
  for(const auto of ['ДА','НЕТ']){
   const contract=await add('contracts',{nomer_dogovora:'12345678901234567890-'+auto,predmet_dogovora:'СИНТЕТИЧЕСКИЙ договор комплексного технического сопровождения и поставки оборудования для учебной информационной системы',stoimost_dogovora:'123456789.99',avtoprodlenie_dogovora:auto,primechanie:note},{'files[]':doc});
   if(!refs.contracts){refs.contracts=contract.id;save();}
  }
  refs.bank_guarantees=(await add('bank_guarantees',{reestr_nomer:'98765432101234567890',bank_garant:'СИНТЕТИЧЕСКИЙ банк учебных финансовых гарантий и демонстрационных проектов',razmer_garantii:'123456789.99',stoimost_garantii:'99999999.99',primechanie:note},{'files[]':doc})).id;save();
  refs.commercial_offers=(await add('commercial_offers',{tema_predlozheniya:'СИНТЕТИЧЕСКОЕ коммерческое предложение комплексного оснащения и технического сопровождения учебного подразделения',primechanie:note},{'files[]':doc})).id;save();
  manifest.completed=true;save();
  console.log(JSON.stringify({status:'created',synthetic:true,counts:Object.fromEntries(order.map(s=>[s,ids[s].length]))}));
 }finally{await api.dispose();}
})().catch(error=>{console.error(error.message);process.exitCode=1;});
