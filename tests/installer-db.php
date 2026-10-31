<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
try{
 $in=json_decode(stream_get_contents(STDIN),true,32,JSON_THROW_ON_ERROR);$c=$in['connection'];$database=$in['database'];
 if(($c['env']??'')!=='testing'||!in_array($c['host'],['localhost','127.0.0.1'],true)||!preg_match('/^tendercrm_qa_[A-Za-z0-9_]+$/D',$c['reference_database'])||!preg_match('/^tendercrm_qa_install_[a-f0-9]{20}$/D',$database))throw new RuntimeException('scope');
 $pdo=new PDO('mysql:host='.$c['host'].';port='.(int)$c['port'].';charset=utf8mb4',$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 $op=$in['operation'];$result=[];
 if($op==='create'){$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME=?');$q->execute([$database]);if($q->fetchColumn())throw new RuntimeException('collision');$pdo->exec("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");}
 elseif($op==='drop')$pdo->exec("DROP DATABASE IF EXISTS `$database`");
 elseif(in_array($op,['restricted_create','restricted_drop'],true)){
  $user=$in['username']??'';if($user!=='qa_inst_'.substr($database,strlen('tendercrm_qa_install_')))throw new RuntimeException('account_scope');
  if($op==='restricted_create'){$q=$pdo->prepare('SELECT COUNT(*) FROM mysql.user WHERE User=?');$q->execute([$user]);if($q->fetchColumn())throw new RuntimeException('account_collision');$pdo->exec('CREATE USER '.$pdo->quote($user)."@'%' IDENTIFIED BY ".$pdo->quote($in['password']));try{$scope=str_replace('_','\\_',$database);$pdo->exec("GRANT SELECT ON `$scope`.* TO ".$pdo->quote($user)."@'%'");}catch(Throwable $e){$pdo->exec('DROP USER '.$pdo->quote($user)."@'%'");throw $e;}}
  else $pdo->exec('DROP USER IF EXISTS '.$pdo->quote($user)."@'%'");
  $result['account_host']='%';
 }
 elseif($op==='restricted_probe'){
  $user=$in['username']??'';if(!is_string($user)||!preg_match('/^[A-Za-z0-9_.@-]{1,50}$/D',$user))throw new RuntimeException('account_scope');
  try{$restricted=new PDO('mysql:host='.$c['host'].';port='.(int)$c['port'].';dbname='.$database.';charset=utf8mb4',$user,$in['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}catch(PDOException $e){throw new RuntimeException('restricted_connection_failed',0,$e);}
  if($restricted->query('SELECT DATABASE()')->fetchColumn()!==$database||(int)$restricted->query('SELECT 1')->fetchColumn()!==1)throw new RuntimeException('restricted_select_failed');
  $current=(string)$restricted->query('SELECT CURRENT_USER()')->fetchColumn();
  $result=['connected'=>true,'select_works'=>true,'selected_database_matches'=>true,'account_host'=>substr($current,strrpos($current,'@')+1)];
 }
 else{
  $pdo->exec("USE `$database`");
  if($op==='sentinel'){$pdo->exec('CREATE TABLE qa_keep(id INT PRIMARY KEY,note VARCHAR(40) NOT NULL)ENGINE=InnoDB');$pdo->exec("INSERT INTO qa_keep VALUES(1,'existing data preserved')");}
  elseif($op==='snapshot'){
   $offset=(new DateTimeImmutable('now',new DateTimeZone('Europe/Moscow')))->format('P');$pdo->exec('SET SESSION time_zone='.$pdo->quote($offset));
   $tables=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);foreach($tables as $table){if(!preg_match('/^[a-z_]+$/D',$table))throw new RuntimeException('table');$result['counts'][$table]=(int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();}$result['counts']=(object)($result['counts']??[]);
   if(in_array('users',$tables,true)){$q=$pdo->prepare('SELECT id,password,role FROM users WHERE username=?');$q->execute([$in['username']??'']);$admin=$q->fetch();$result['admin_valid']=$admin&&$admin['role']==='Администратор'&&password_verify($in['password']??'',$admin['password']);$result['admin_cost']=$admin?password_get_info($admin['password'])['options']['cost']:null;}
   if(in_array('qa_keep',$tables,true))$result['sentinel']=$pdo->query('SELECT note FROM qa_keep WHERE id=1')->fetchColumn();
   if(in_array('bank_guarantees',$tables,true))$result['guarantee_customer_mismatch']=(int)$pdo->query('SELECT COUNT(*) FROM bank_guarantees b JOIN tenders t ON t.id=b.tender_id WHERE NOT(b.customer_id<=>t.customers_id)')->fetchColumn();
   if(in_array('tenders',$tables,true))$result['demo_integrity']=[
    'future_tender_fact'=>(int)$pdo->query('SELECT COUNT(*) FROM tenders WHERE data_okonchaniya_podachi_zayavok>CURRENT_TIMESTAMP AND (actual_result_date IS NOT NULL OR award_price IS NOT NULL OR winner_name IS NOT NULL)')->fetchColumn(),
    'tender_months'=>(int)$pdo->query("SELECT COUNT(DISTINCT DATE_FORMAT(data_okonchaniya_podachi_zayavok,'%Y-%m')) FROM tenders")->fetchColumn(),
    'customer_created_future'=>(int)$pdo->query('SELECT COUNT(*) FROM customers WHERE created_at>CURRENT_TIMESTAMP')->fetchColumn(),
    'employee_created_future'=>(int)$pdo->query('SELECT COUNT(*) FROM executors WHERE created_at>CURRENT_TIMESTAMP')->fetchColumn(),
    'contract_reversed'=>(int)$pdo->query('SELECT COUNT(*) FROM contracts WHERE data_okonchaniya<data_nachala')->fetchColumn(),
    'guarantee_reversed'=>(int)$pdo->query('SELECT COUNT(*) FROM bank_guarantees WHERE srok_okonchaniya<data_vidachi')->fetchColumn(),
    'offer_reversed'=>(int)$pdo->query('SELECT COUNT(*) FROM commercial_offers WHERE data_otveta<data_otpravki')->fetchColumn(),
    'guarantee_contract_tender_mismatch'=>(int)$pdo->query('SELECT COUNT(*) FROM bank_guarantees b JOIN contracts c ON c.id=b.contract_id WHERE NOT(b.tender_id<=>c.tender_id)')->fetchColumn()];
  }else throw new RuntimeException('operation');
 }
 echo json_encode(['status'=>'passed']+$result,JSON_THROW_ON_ERROR);
}catch(Throwable $e){
 $code=$e instanceof RuntimeException&&preg_match('/^[a-z_]{1,64}$/D',$e->getMessage())?$e->getMessage():'fixture_operation_failed';
 $pdoError=$e instanceof PDOException?$e:($e->getPrevious() instanceof PDOException?$e->getPrevious():null);
 fwrite(STDERR,json_encode(['status'=>'failed','error_code'=>$code,'driver_code'=>$pdoError?(int)($pdoError->errorInfo[1]??0):null,'credentials_printed'=>false],JSON_THROW_ON_ERROR).PHP_EOL);exit(2);
}
