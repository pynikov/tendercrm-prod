<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/config.php';
$audit=in_array('--audit-only',$argv,true);$issues=[];
$modernCustomer=(bool)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='customers' AND COLUMN_NAME='identifier_mode'")->fetchColumn();
$checks=[
 'contracts_negative'=>'SELECT COUNT(*) FROM contracts WHERE stoimost_dogovora<0',
 'contracts_dates'=>'SELECT COUNT(*) FROM contracts WHERE data_okonchaniya<data_nachala',
 'guarantees_negative'=>'SELECT COUNT(*) FROM bank_guarantees WHERE razmer_garantii<0 OR stoimost_garantii<0',
 'guarantees_dates'=>'SELECT COUNT(*) FROM bank_guarantees WHERE srok_okonchaniya<data_vidachi',
 'guarantees_customer_mismatch'=>'SELECT COUNT(*) FROM bank_guarantees b JOIN tenders t ON t.id=b.tender_id WHERE t.customers_id IS NULL OR b.customer_id<>t.customers_id',
 'tenders_negative'=>'SELECT COUNT(*) FROM tenders WHERE nachalnaya_cena_kontrakta<0 OR razmer_obespecheniya_zayavki<0 OR razmer_obespecheniya_kontrakta<0',
 'tenders_dates'=>'SELECT COUNT(*) FROM tenders WHERE data_provedeniya_procedury_predlozheniy<data_okonchaniya_podachi_zayavok OR data_podvedeniya_itogov<DATE(data_okonchaniya_podachi_zayavok) OR data_podvedeniya_itogov<DATE(data_provedeniya_procedury_predlozheniy)',
 'offers_dates'=>'SELECT COUNT(*) FROM commercial_offers WHERE data_otveta<data_otpravki',
 'customer_identifiers'=>'SELECT COUNT(*) FROM customers WHERE inn IS NULL OR inn NOT REGEXP \'^[0-9]{10}([0-9]{2})?$\' OR ogrn NOT REGEXP \'^[0-9]{13}([0-9]{2})?$\'',
 'employee_multiple_accounts'=>'SELECT COUNT(*) FROM (SELECT executor_id FROM users WHERE executor_id IS NOT NULL GROUP BY executor_id HAVING COUNT(*)>1) duplicate_links'
];
if($modernCustomer)$checks['customer_identifiers']="SELECT COUNT(*) FROM customers WHERE record_state='active' AND identifier_mode='ru' AND (inn IS NULL OR inn NOT REGEXP '^[0-9]{10}([0-9]{2})?$' OR ogrn NOT REGEXP '^[0-9]{13}([0-9]{2})?$')";
foreach($checks as $name=>$sql){$n=(int)$pdo->query($sql)->fetchColumn();if($n)$issues[$name]=$n;}
$foreign=$pdo->query("SELECT k.TABLE_NAME,k.CONSTRAINT_NAME,k.COLUMN_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.UPDATE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.CONSTRAINT_SCHEMA=DATABASE() AND r.DELETE_RULE='CASCADE'")->fetchAll();
if($audit){echo json_encode(['data_issues'=>$issues,'cascade_constraints'=>count($foreign)],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($issues?2:0);}
$warnings=[];
foreach(['customer_identifiers','tenders_dates'] as $legacy)if(isset($issues[$legacy])){$warnings[$legacy]=$issues[$legacy];unset($issues[$legacy]);}
if($issues){fwrite(STDERR,'Data audit failed. Run --audit-only and resolve existing records before migrating.'.PHP_EOL);exit(2);}
$count=0;
$widened=0;
foreach(['contracts','bank_guarantees','commercial_offers'] as $table){$q=$pdo->prepare("SELECT DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME='dokumenty'");$q->execute([$table]);if($q->fetchColumn()==='varchar'){$pdo->exec("ALTER TABLE `$table` MODIFY `dokumenty` TEXT NULL");$widened++;}}
foreach($foreign as $fk){foreach($fk as $identifier)if(!preg_match('/^[A-Za-z0-9_]+$/',$identifier))throw new RuntimeException('Unexpected schema identifier');
 $newName=substr($fk['CONSTRAINT_NAME'],0,60).'_r';
 $pdo->exec('ALTER TABLE `'.$fk['TABLE_NAME'].'` DROP FOREIGN KEY `'.$fk['CONSTRAINT_NAME'].'`, ADD CONSTRAINT `'.$newName.'` FOREIGN KEY (`'.$fk['COLUMN_NAME'].'`) REFERENCES `'.$fk['REFERENCED_TABLE_NAME'].'` (`'.$fk['REFERENCED_COLUMN_NAME'].'`) ON DELETE RESTRICT ON UPDATE '.$fk['UPDATE_RULE']);$count++;
}
$linksAdded=0;
foreach(['users'=>['uq_users_executor'=>'executor_id'],'tenders'=>['uq_tenders_customer_link'=>'id,customers_id']] as $table=>$indexes)foreach($indexes as $name=>$columns){$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?');$q->execute([$table,$name]);if(!$q->fetchColumn()){$pdo->exec("ALTER TABLE `$table` ADD UNIQUE KEY `$name` ($columns)");$linksAdded++;}}
$q=$pdo->query("SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='bank_guarantees' AND CONSTRAINT_NAME='fk_guarantee_tender_customer'");
if(!$q->fetchColumn()){$pdo->exec('ALTER TABLE bank_guarantees ADD CONSTRAINT fk_guarantee_tender_customer FOREIGN KEY (tender_id,customer_id) REFERENCES tenders(id,customers_id) ON DELETE RESTRICT ON UPDATE RESTRICT');$linksAdded++;}
$constraints=[
 'contracts'=>['chk_contract_cost'=>'stoimost_dogovora >= 0','chk_contract_dates'=>'data_okonchaniya >= data_nachala'],
 'bank_guarantees'=>['chk_guarantee_cost'=>'razmer_garantii >= 0 AND stoimost_garantii >= 0','chk_guarantee_dates'=>'srok_okonchaniya >= data_vidachi'],
 'tenders'=>['chk_tender_cost'=>'nachalnaya_cena_kontrakta >= 0 AND razmer_obespecheniya_zayavki >= 0 AND razmer_obespecheniya_kontrakta >= 0'],
 'commercial_offers'=>['chk_offer_dates'=>'data_otveta IS NULL OR data_otpravki IS NULL OR data_otveta >= data_otpravki']
];
$added=0;
foreach($constraints as $table=>$items)foreach($items as $name=>$expression){$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME=? AND CONSTRAINT_NAME=?');$q->execute([$table,$name]);if(!$q->fetchColumn()){$pdo->exec("ALTER TABLE `$table` ADD CONSTRAINT `$name` CHECK ($expression)");$added++;}}
require_once dirname(__DIR__).'/database/migrations/20261031_workflow.php';
$workflow=migrate_workflow_030($pdo);
echo json_encode(['restrict_foreign_keys_applied'=>$count,'checks_added'=>$added,'document_columns_widened'=>$widened,'relation_constraints_added'=>$linksAdded,'data_issues'=>$issues,'legacy_data_warnings'=>$warnings,'workflow'=>$workflow]).PHP_EOL;
