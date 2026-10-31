<?php
/** Integration regressions; only run against a disposable QA database. */
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/app/business_helpers.php';
require_once __DIR__.'/qa_guard.php';require_test_qa_environment((string)$dbName,(string)$dbHost);
$checks=0;
function check_business(bool $ok,string $message):void{global $checks;if(!$ok)throw new RuntimeException($message);$checks++;}
function invalid_business(PDO $pdo,string $section,array $data,string $field):void{
    try{business_validate($pdo,$section,$data);throw new RuntimeException('Expected validation rejection for '.$field);}
    catch(BusinessValidationException $e){check_business(isset($e->fields[$field]),'Missing validation for '.$field);}
}
check_business(business_document_paths('a,b')===['a','b'],'CSV parser');
check_business(business_document_paths('a|b')===['a','b'],'Pipe parser');
check_business(business_document_paths('["a,b","c"]')===['a,b','c'],'JSON parser preserves comma');
check_business(business_document_paths(null)===[],'Null documents');
check_business(business_storage_relative('uploads/techdocs/a.zip','tenders')==='tenders/uploads/techdocs/a.zip','Legacy tender path');
foreach(['../config.php','contracts/dogovora/../../config.php','contracts/dogovora/%2e%2e/config.php','contracts/dogovora/a\\b.pdf','commercial_offers/docs/a.pdf'] as $path){
    try{business_storage_relative($path,'contracts');throw new RuntimeException('Traversal was accepted');}
    catch(InvalidArgumentException $e){check_business(true,'Rejected unsafe path');}
}
$suffix=substr(bin2hex(random_bytes(5)),0,10);
$customer=['polnoe_naimenovanie'=>'QA validation '.$suffix,'inn'=>'7712345678','ogrn'=>'1234567890123','yuridicheskiy_adres'=>'QA address','fio_rukovoditelya'=>'QA Person','dolzhnost'=>'QA Role','telefon'=>'+7 900 123-45-67','email'=>'qa@example.invalid','primechanie'=>'Synthetic test'];
$pdo->beginTransaction();
try{
 $pdo->prepare('INSERT INTO customers (polnoe_naimenovanie,inn,ogrn,yuridicheskiy_adres,fio_rukovoditelya,dolzhnost,telefon,email,primechanie) VALUES (?,?,?,?,?,?,?,?,?)')->execute(array_values($customer));
 $cid=(int)$pdo->lastInsertId();
 $customer2=$customer;$customer2['inn']='7712345679';$customer2['ogrn']='1234567890124';
 $pdo->prepare('INSERT INTO customers (polnoe_naimenovanie,inn,ogrn,yuridicheskiy_adres,fio_rukovoditelya,dolzhnost,telefon,email,primechanie) VALUES (?,?,?,?,?,?,?,?,?)')->execute(array_values($customer2));
 $cid2=(int)$pdo->lastInsertId();
 invalid_business($pdo,'customers',array_replace($customer,['inn'=>'12345678901']),'inn');
 invalid_business($pdo,'customers',array_replace($customer,['ogrn'=>'12345678901234']),'ogrn');
 invalid_business($pdo,'customers',array_replace($customer,['email'=>'not-an-email']),'email');
 invalid_business($pdo,'customers',array_replace($customer,['telefon'=>['bad']]),'telefon');
 invalid_business($pdo,'customers',array_replace($customer,['polnoe_naimenovanie'=>str_repeat('a',256)]),'polnoe_naimenovanie');
 invalid_business($pdo,'customers',$customer,'inn');
 $contract=['predmet_dogovora'=>'QA validation','nomer_dogovora'=>'QA-'.$suffix,'data_nachala'=>'2026-10-01','data_okonchaniya'=>'2026-10-31','avtoprodlenie_dogovora'=>'НЕТ','stoimost_dogovora'=>'0','primechanie'=>'','customer_id'=>(string)$cid];
 check_business(business_validate($pdo,'contracts',$contract)['stoimost_dogovora']==='0','Zero amount must be valid');
 check_business(business_validate($pdo,'contracts',array_replace($contract,['stoimost_dogovora'=>'12,34']))['stoimost_dogovora']==='12.34','Decimal comma normalization');
 foreach(['-1','1e4','NaN','1.001','9999999999999999999'] as $value)invalid_business($pdo,'contracts',array_replace($contract,['stoimost_dogovora'=>$value]),'stoimost_dogovora');
 invalid_business($pdo,'contracts',array_replace($contract,['data_nachala'=>'2026-02-31']),'data_nachala');
 invalid_business($pdo,'contracts',array_replace($contract,['data_okonchaniya'=>'2026-09-30']),'data_okonchaniya');
 invalid_business($pdo,'contracts',array_replace($contract,['customer_id'=>'999999999']),'customer_id');
 invalid_business($pdo,'contracts',array_replace($contract,['avtoprodlenie_dogovora'=>'maybe']),'avtoprodlenie_dogovora');
 $employee=['login_ispolnitelya'=>'qa_'.$suffix,'fio_ispolnitelya'=>'QA Person','dolzhnost_ispolnitelya'=>'QA Role','telefon'=>'+79001234567','email'=>'employee-'.$suffix.'@example.invalid','status'=>'Работает','primechanie'=>'','parol_ispolnitelya'=>'Test-password-long'];
 $profile=array_diff_key($employee,array_flip(['login_ispolnitelya','parol_ispolnitelya']));$validated=business_validate($pdo,'executors',$profile);$_SESSION['user']=['role'=>'Администратор'];
 foreach(['short',str_repeat('a',73)] as $password){
  try{business_before_save($pdo,'executors',null,[],$validated,array_merge($profile,['grant_access'=>'1','account_username'=>'qa_grant_'.$suffix,'account_password'=>$password,'account_password_confirm'=>$password]));throw new RuntimeException('Invalid account password accepted');}
  catch(BusinessValidationException $e){check_business(isset($e->fields['account_password']),'Account password policy moved to explicit grant');}
 }
 try{business_before_save($pdo,'executors',null,[],$validated,['parol_ispolnitelya'=>'forbidden']);throw new RuntimeException('Legacy password write accepted');}catch(BusinessValidationException $e){check_business(isset($e->fields['parol_ispolnitelya']),'Legacy password stays readonly');} 
 invalid_business($pdo,'executors',array_replace($employee,['status'=>'unknown']),'status');
 try{business_before_save($pdo,'executors',null,[],$validated,['login_ispolnitelya'=>'../bad']);throw new RuntimeException('Legacy identity write accepted');}catch(BusinessValidationException $e){check_business(isset($e->fields['login_ispolnitelya']),'Legacy identity stays readonly');}
 foreach(['dict_tip_zakupki','dict_status_zayavki','dict_rezultat','dict_sposob_opredeleniya'] as $table)$pdo->prepare("INSERT INTO `$table` (name,is_active,sort_order) VALUES (?,1,0)")->execute(['QA-'.$suffix]);
 $tender=['executors_id'=>'','nomer_procedury'=>'QA-'.$suffix,'obekt_zakupki'=>'QA procurement','nachalnaya_cena_kontrakta'=>'1000.00','tip_zakupki'=>'QA-'.$suffix,'status_zayavki'=>'QA-'.$suffix,'rezultat'=>'QA-'.$suffix,'sposob_opredeleniya_pobeditelya'=>'QA-'.$suffix,'data_okonchaniya_podachi_zayavok'=>'2026-10-01T12:00','data_provedeniya_procedury_predlozheniy'=>'2026-10-02T12:00','data_podvedeniya_itogov'=>'2026-10-03','razmer_obespecheniya_zayavki'=>'0','razmer_obespecheniya_kontrakta'=>'0','torgovaya_ploshchadka_id'=>'','ssylka_na_istochnik'=>'https://example.invalid/tender','customers_id'=>(string)$cid,'primechanie'=>''];
 check_business(business_validate($pdo,'tenders',$tender)['data_okonchaniya_podachi_zayavok']==='2026-10-01 12:00:00','Datetime local normalization');
 invalid_business($pdo,'tenders',array_replace($tender,['ssylka_na_istochnik'=>'javascript:alert(1)']),'ssylka_na_istochnik');
 invalid_business($pdo,'tenders',array_replace($tender,['data_podvedeniya_itogov'=>'2026-10-01']),'data_podvedeniya_itogov');
 invalid_business($pdo,'tenders',array_replace($tender,['status_zayavki'=>'tampered']),'status_zayavki');
 $data=business_validate($pdo,'tenders',$tender);$data['tekhnicheskaya_dokumentatsiya']='';$keys=array_keys($data);
 $pdo->prepare('INSERT INTO tenders (`'.implode('`,`',$keys).'`) VALUES ('.implode(',',array_fill(0,count($keys),'?')).')')->execute(array_values($data));$tid=(int)$pdo->lastInsertId();
 $guarantee=['reestr_nomer'=>'QA-'.$suffix,'bank_garant'=>'QA Bank','razmer_garantii'=>'1000','stoimost_garantii'=>'10','data_vidachi'=>'2026-10-01','srok_okonchaniya'=>'2026-10-31','customer_id'=>(string)$cid,'tender_id'=>(string)$tid,'primechanie'=>''];
 check_business((int)business_validate($pdo,'bank_guarantees',$guarantee)['tender_id']===$tid,'Matching guarantee customer');
 invalid_business($pdo,'bank_guarantees',array_replace($guarantee,['customer_id'=>(string)$cid2]),'tender_id');
 invalid_business($pdo,'bank_guarantees',array_replace($guarantee,['srok_okonchaniya'=>'2026-09-30']),'srok_okonchaniya');
 $columns=array_keys($guarantee);
 $pdo->prepare('INSERT INTO bank_guarantees (`'.implode('`,`',$columns).'`) VALUES ('.implode(',',array_fill(0,count($columns),'?')).')')->execute(array_values($guarantee));
 $guaranteeId=(int)$pdo->lastInsertId();
 business_validate_tender_customer_change($pdo,$tid,$cid,'000'.$cid);check_business(true,'Equivalent customer IDs do not count as a change');
 foreach([$cid2,null,''] as $next){
  try{business_validate_tender_customer_change($pdo,$tid,$cid,$next);throw new RuntimeException('Expected guarantee/customer relation rejection');}
  catch(BusinessValidationException $e){check_business(isset($e->fields['customers_id']),'Customer change errors must target the customer field');}
 }
 $pdo->prepare('DELETE FROM bank_guarantees WHERE id=?')->execute([$guaranteeId]);
 business_validate_tender_customer_change($pdo,$tid,$cid,$cid2);check_business(true,'Customer changes are allowed after guarantees are removed');
 echo json_encode(['passed'=>$checks,'failed'=>0,'database_rolled_back'=>true],JSON_THROW_ON_ERROR).PHP_EOL;
}finally{if($pdo->inTransaction())$pdo->rollBack();}
