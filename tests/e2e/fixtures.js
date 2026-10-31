const {expect}=require('@playwright/test');
const {db}=require('./helpers');
const fs=require('node:fs'),path=require('node:path'),{execFileSync}=require('node:child_process');
const tag=()=>Date.now().toString()+Math.floor(Math.random()*1000);
function payload(section,refs={},suffix=tag()){
 const innBase=suffix.slice(-9).padStart(9,'9');const inn=innBase+(innBase.split('').reduce((sum,d,i)=>sum+Number(d)*[2,4,10,3,5,9,4,6,8][i],0)%11%10);const ogrnBase=suffix.slice(-12).padStart(12,'9');const ogrn=ogrnBase+String(BigInt(ogrnBase)%11n%10n);
 const customer={polnoe_naimenovanie:'Тестовая организация '+suffix,inn,ogrn,yuridicheskiy_adres:'Тестовый адрес, 1',fio_rukovoditelya:'Тестовый Руководитель',dolzhnost:'Директор',telefon:'+7 (999) 000-00-00',email:'qa'+suffix+'@example.invalid',primechanie:'Синтетические данные для автоматических тестов'};
 const data={
 customers:customer,
 executors:{fio_ispolnitelya:'Тестовый Сотрудник '+suffix,dolzhnost_ispolnitelya:'Специалист',telefon:'+79990000000',email:'emp'+suffix+'@example.invalid',status:'Работает',primechanie:'Тест'},
 responsible_persons:{fio_otvetstvennogo:'Контакт '+suffix,dolzhnost:'Специалист',telefon:'+79990000000',email:'contact'+suffix+'@example.invalid',customer_id:String(refs.customer),primechanie:'Тест'},
 tenders:{executors_id:String(refs.employee||''),nomer_procedury:'QA-'+suffix,obekt_zakupki:'Тестовая закупка '+suffix,nachalnaya_cena_kontrakta:'12345,67',tip_zakupki:'44-ФЗ',status_zayavki:'Подготовка заявки',rezultat:'Играем',sposob_opredeleniya_pobeditelya:'Иной способ',data_okonchaniya_podachi_zayavok:'2026-11-01T12:00',data_provedeniya_procedury_predlozheniy:'2026-11-02T12:00',data_podvedeniya_itogov:'2026-11-03',razmer_obespecheniya_zayavki:'0',razmer_obespecheniya_kontrakta:'100',torgovaya_ploshchadka_id:'',ssylka_na_istochnik:'https://example.invalid/tender',customers_id:String(refs.customer),primechanie:'Тест'},
 contracts:{predmet_dogovora:'Тестовый договор '+suffix,nomer_dogovora:'QA-'+suffix,data_nachala:'2026-11-01',data_okonchaniya:'2027-11-01',avtoprodlenie_dogovora:'НЕТ',stoimost_dogovora:'1000,50',customer_id:String(refs.customer),primechanie:'Тест'},
 bank_guarantees:{reestr_nomer:'QA-'+suffix,bank_garant:'Тестовый банк',razmer_garantii:'1000',stoimost_garantii:'10.50',data_vidachi:'2026-11-01',srok_okonchaniya:'2027-11-01',customer_id:String(refs.customer),tender_id:String(refs.tender),primechanie:'Тест'},
 commercial_offers:{tema_predlozheniya:'Тестовое предложение '+suffix,tip_predlozheniya:'Коммерческое',data_otpravki:'2026-11-01',data_otveta:'2026-11-02',rezultat:'Ожидание',customer_id:String(refs.customer),primechanie:'Тест'}
 };return {record_state:'active',...data[section]};
}
const keys={customers:'inn',executors:'fio_ispolnitelya',responsible_persons:'fio_otvetstvennogo',tenders:'nomer_procedury',contracts:'nomer_dogovora',bank_guarantees:'reestr_nomer',commercial_offers:'tema_predlozheniya'};
async function create(api,csrf,section,data,files={}){
 const options=Object.keys(files).length?{multipart:{...data,csrf_token:csrf,...files}}:{form:{...data,csrf_token:csrf}};
 const r=await api.post(`/${section}/create.php`,{...options,maxRedirects:0});expect(r.status(),`${section}: ${(await r.text()).replace(/<[^>]+>/g,' ').slice(0,250)}`).toBe(303);
 const rows=db(`SELECT * FROM ${section} WHERE ${keys[section]}=? ORDER BY id DESC LIMIT 1`,[data[keys[section]]]).rows;expect(rows.length).toBe(1);return rows[0];
}
async function baseline(api,csrf){const customer=await create(api,csrf,'customers',payload('customers'));const employee=await create(api,csrf,'executors',payload('executors'));const refs={customer:customer.id,employee:employee.id};const tender=await create(api,csrf,'tenders',payload('tenders',refs));return {...refs,tender:tender.id};}
async function archiveRecord(api,csrf,section,id){const record=db(`SELECT revision FROM ${section} WHERE id=?`,[id]).rows[0];if(!record)throw Error('Missing synthetic record');return api.post('/'+section+'/delete.php',{form:{id:String(id),_revision:String(record.revision),csrf_token:csrf},maxRedirects:0});}
function purgeFixtures(records){
 // Explicit local-only fixture teardown, separate from the product's archive contract.
 const files=new Set();const columns=['dokumenty','tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'];
 const collect=record=>{if(!record)return;for(const column of columns){const raw=record[column];if(!raw)continue;let paths;try{paths=JSON.parse(raw);}catch{paths=String(raw).split(/[|,]/);}if(Array.isArray(paths))for(const file of paths)if(typeof file==='string')files.add(file);}};
 for(const [section,id]of [...records].reverse()){
  if(!Object.hasOwn(keys,section)||!Number.isInteger(Number(id)))throw Error('Invalid fixture key');
  collect(db(`SELECT * FROM ${section} WHERE id=?`,[id]).rows[0]);for(const event of db('SELECT before_data,after_data FROM audit_events WHERE section=? AND record_id=?',[section,id]).rows)for(const key of ['before_data','after_data']){try{collect(JSON.parse(event[key]));}catch{}}
  db('DELETE FROM audit_events WHERE section=? AND record_id=?',[section,id]);if(section==='executors')db('DELETE FROM users WHERE executor_id=?',[id]);db(`DELETE FROM ${section} WHERE id=?`,[id]);
 }
 if(files.size){const storage=fs.realpathSync(execFileSync('php',['-r',"require 'config.php';if(getenv('TENDERCRM_ENV')!=='testing'||!str_contains(getenv('TENDERCRM_DB_NAME'),'_qa_'))exit(2);echo storage_path();"],{cwd:path.join(__dirname,'../..'),encoding:'utf8'}).trim());for(const relative of files){if(!/^(?:tenders\/uploads\/(?:techdocs|zayavka|protokoly)|contracts\/dogovora|bank_guarantees\/guarantees|commercial_offers\/docs)\/[a-f0-9]{32}_/.test(relative)||relative.includes('..'))continue;const file=path.resolve(storage,relative);if(file.startsWith(storage+path.sep)&&fs.existsSync(file)&&fs.lstatSync(file).isFile()&&!fs.lstatSync(file).isSymbolicLink())fs.unlinkSync(file);}}
}
module.exports={payload,keys,create,baseline,archiveRecord,purgeFixtures};
