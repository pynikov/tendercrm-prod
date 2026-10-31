<?php
declare(strict_types=1);
require dirname(__DIR__).'/config.php';
require dirname(__DIR__).'/app/business_helpers.php';
require dirname(__DIR__).'/app/maintenance.php';
require dirname(__DIR__).'/app/settings_services.php';
require_once __DIR__.'/qa_guard.php';require_test_qa_environment((string)$dbName,(string)$dbHost);
$checks=0;$ids=[];$paths=[];$backup=null;$tag='qa_foundation_'.bin2hex(random_bytes(6));
function tx_check(bool $condition,string $message):void{global $checks;if(!$condition)throw new RuntimeException($message);$checks++;}
function tx_offer(PDO $pdo,int $id):array{$q=$pdo->prepare('SELECT * FROM commercial_offers WHERE id=?');$q->execute([$id]);return $q->fetch(PDO::FETCH_ASSOC);}
function tx_input(array $row,array $replace=[]):array{return array_merge(array_intersect_key($row,array_flip(business_fields('commercial_offers'))),['_revision'=>(string)$row['revision']],$replace);}
$actor=$pdo->query("SELECT * FROM users WHERE role='Администратор' AND is_active=1 AND is_read_only=0 LIMIT 1")->fetch(PDO::FETCH_ASSOC);if(!$actor)throw new RuntimeException('Synthetic QA administrator required');$_SESSION=['user'=>$actor];$_FILES=[];
try{
    $directory=storage_path('commercial_offers/docs');if(!is_dir($directory))mkdir($directory,0750,true);
    foreach(['A','B','C','unattached'] as $letter){$path='commercial_offers/docs/'.$tag.'_'.$letter.'.txt';file_put_contents(storage_path($path),'Synthetic foundation regression '.$letter);$paths[$letter]=$path;}
    $draft=['tema_predlozheniya'=>$tag,'_save_draft'=>'1'];
    $id=business_save($pdo,'commercial_offers',null,$draft,'update',['dokumenty'=>json_encode([$paths['A'],$paths['B'],$paths['C']])]);$ids[]=$id;$first=tx_offer($pdo,$id);tx_check((int)$first['revision']===1&&$first['record_state']==='draft','Create revision/draft');
    $q=$pdo->prepare("SELECT * FROM audit_events WHERE section='commercial_offers' AND record_id=? ORDER BY id");$q->execute([$id]);$create=$q->fetch(PDO::FETCH_ASSOC);tx_check($create['action']==='create'&&is_array(json_decode($create['after_data'],true)),'Creation audit snapshot');
    business_save($pdo,'commercial_offers',$id,tx_input($first,['delete_old'=>[$paths['A']]]));$second=tx_offer($pdo,$id);tx_check((int)$second['revision']===2,'Update increments revision');
    try{business_save($pdo,'commercial_offers',$id,tx_input($first,['delete_old'=>[$paths['B']]]));throw new RuntimeException('Stale edit accepted');}catch(BusinessConflictException $e){tx_check(isset($e->fields['conflict']),'Stale edit conflicts');}
    tx_check(tx_offer($pdo,$id)===$second,'Stale edit leaves full row unchanged');
    business_save($pdo,'commercial_offers',$id,tx_input($second,['delete_old'=>[$paths['B']]]));$third=tx_offer($pdo,$id);tx_check(business_document_paths($third['dokumenty'])===[$paths['C']],'Stable B deletion cannot remove C');
    foreach(['A','B','C'] as $letter)tx_check(is_file(storage_path($paths[$letter])),'Historical file retained');
    foreach([['delete_old'=>[1=>'1']],['delete_old'=>[$paths['unattached']]],['delete_old'=>['../.env']],['_revision'=>[]]] as $bad){try{business_save($pdo,'commercial_offers',$id,tx_input($third,$bad));throw new RuntimeException('Malformed mutation accepted');}catch(BusinessValidationException $e){tx_check(true,'Malformed path/index/revision rejected');}}
    tx_check(tx_offer($pdo,$id)===$third,'Rejected mutations preserve row');
    $refs=document_references($pdo);foreach(['A','B','C'] as $letter)tx_check(isset($refs[$paths[$letter]]),'Maintenance includes historical reference');
    business_restore_version($pdo,'commercial_offers',$id,(int)$create['id'],'after',['_revision'=>$third['revision']]);$fourth=tx_offer($pdo,$id);tx_check((int)$fourth['revision']===4&&business_document_paths($fourth['dokumenty'])===[$paths['A'],$paths['B'],$paths['C']],'Version restoration validates and creates new revision');
    business_archive($pdo,'commercial_offers',$id,['_revision'=>$fourth['revision']]);$archived=tx_offer($pdo,$id);tx_check((int)$archived['revision']===5&&$archived['archived_at']!==null,'Archive retains ID and bumps revision');
    try{business_save($pdo,'commercial_offers',$id,tx_input($archived));throw new RuntimeException('Archived edit accepted');}catch(BusinessConflictException $e){tx_check(true,'Archived edit must restore first');}
    business_archive($pdo,'commercial_offers',$id,['_revision'=>$archived['revision']],true);$restored=tx_offer($pdo,$id);tx_check((int)$restored['revision']===6&&$restored['archived_at']===null,'Archive restore same ID/revision');
    $q=$pdo->prepare("SELECT revision,action,before_data,after_data FROM audit_events WHERE section='commercial_offers' AND record_id=? ORDER BY id");$q->execute([$id]);$events=$q->fetchAll(PDO::FETCH_ASSOC);tx_check(array_map(fn($r)=>(int)$r['revision'],$events)===[1,2,3,4,5,6],'Audit revision sequence exact, failures create no history');
    $pdo->beginTransaction();audit_log($pdo,'commercial_offers',$id,'probe',['password'=>'DO_NOT_STORE','parol_ispolnitelya'=>'DO_NOT_STORE'],['csrf_token'=>'DO_NOT_STORE','id'=>$id]);$last=(int)$pdo->lastInsertId();$pdo->rollBack();$q=$pdo->prepare('SELECT COUNT(*) FROM audit_events WHERE id=?');$q->execute([$last]);tx_check((int)$q->fetchColumn()===0,'Audit rollback atomic');
    $mutex=settings_private_dir('backups').'/.create.lock';$lock=fopen($mutex,'c');flock($lock,LOCK_EX);try{settings_create_backup($pdo);throw new RuntimeException('Concurrent backup lock ignored');}catch(InvalidArgumentException $e){tx_check(true,'Concurrent manual backup explicitly conflicts');}finally{flock($lock,LOCK_UN);fclose($lock);}
    $backup=settings_create_backup($pdo);$bytes=file_get_contents(settings_private_dir('backups').'/'.$backup);tx_check(str_contains($bytes,'CREATE TABLE `audit_events`')&&str_contains($bytes,'TenderCRM consistent SQL backup'),'Backup includes new audit schema');
    echo json_encode(['status'=>'passed','checks'=>$checks,'qa_database_only'=>true,'synthetic_cleanup'=>'finally'],JSON_THROW_ON_ERROR).PHP_EOL;
}finally{
    if($pdo->inTransaction())$pdo->rollBack();
    foreach($ids as $id){$pdo->prepare("DELETE FROM audit_events WHERE section='commercial_offers' AND record_id=?")->execute([$id]);$pdo->prepare('DELETE FROM commercial_offers WHERE id=? AND tema_predlozheniya=?')->execute([$id,$tag]);}
    foreach($paths as $path)if(is_file(storage_path($path)))unlink(storage_path($path));
    if($backup&&is_file(settings_private_dir('backups').'/'.$backup))unlink(settings_private_dir('backups').'/'.$backup);
}
