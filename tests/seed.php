<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/config.php';
require_once __DIR__.'/qa_guard.php';require_test_qa_environment((string)$dbName,(string)$dbHost);
$roles=['qa_admin'=>'Администратор','qa_manager'=>'Руководитель','qa_none'=>'Пользователь','qa_tenders'=>'Пользователь','qa_customers'=>'Пользователь','qa_inactive'=>'Пользователь','qa_reader'=>'Пользователь','qa_editor'=>'Пользователь','qa_archiver'=>'Пользователь','qa_readonly'=>'Пользователь','qa_readonly_admin'=>'Администратор'];
$sections=['tenders','customers','executors','contracts','bank_guarantees','commercial_offers'];$accounts=[];
$pdo->beginTransaction();
try{
 foreach($roles as $name=>$role){
  $password=bin2hex(random_bytes(16));$data=['username'=>$name,'password'=>app_password_hash($password),'role'=>$role,'is_active'=>$name==='qa_inactive'?0:1,'is_read_only'=>in_array($name,['qa_readonly','qa_readonly_admin'],true)?1:0,'executor_id'=>null];
  foreach($sections as $section){
   $read=in_array($name,['qa_reader','qa_editor','qa_archiver','qa_readonly'],true)||$name===('qa_'.$section);
   $data['access_'.$section]=$read?1:0;$data['access_'.$section.'_write']=$read&&!in_array($name,['qa_reader','qa_archiver'],true)?1:0;$data['access_'.$section.'_delete']=$read&&!in_array($name,['qa_reader','qa_editor'],true)?1:0;
  }
  $columns=array_keys($data);$assign=implode(',',array_map(static fn($field)=>"`$field`=VALUES(`$field`)",array_filter($columns,static fn($f)=>$f!=='username')));
  $sql='INSERT INTO users (`'.implode('`,`',$columns).'`) VALUES ('.implode(',',array_fill(0,count($columns),'?')).') ON DUPLICATE KEY UPDATE '.$assign.',revision=revision+1';$pdo->prepare($sql)->execute(array_values($data));
  $accounts[$name]=['username'=>$name,'password'=>$password,'role'=>$role,'is_read_only'=>$data['is_read_only']];
 }
 foreach(['dict_tip_zakupki'=>['44-ФЗ','223-ФЗ','Коммерческая закупка'],'dict_status_zayavki'=>['Подготовка заявки','Подана','Отклонена'],'dict_rezultat'=>['Играем','Выигран','Проигран'],'dict_sposob_opredeleniya'=>['Электронный аукцион','Конкурс','Иной способ']] as $table=>$values)foreach($values as $i=>$value)$pdo->prepare("INSERT IGNORE INTO `$table` (name,sort_order) VALUES (?,?)")->execute([$value,$i]);
 $pdo->prepare("INSERT INTO app_settings (`key`,value) VALUES ('company_name','TenderCRM · Тестовый стенд'),('active_theme','default') ON DUPLICATE KEY UPDATE value=VALUES(value)")->execute();
 $pdo->commit();
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
$file=__DIR__.'/.qa-users.json';$encoded=json_encode($accounts,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);if(file_put_contents($file,$encoded,LOCK_EX)!==strlen($encoded))throw new RuntimeException('Unable to save private QA credentials');chmod($file,0600);
echo json_encode(['fixture_accounts'=>count($accounts),'database'=>$dbName,'passwords_printed'=>false],JSON_THROW_ON_ERROR).PHP_EOL;
