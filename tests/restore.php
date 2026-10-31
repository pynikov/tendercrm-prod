<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/config.php';
require_once __DIR__.'/qa_guard.php';require_test_qa_environment((string)$dbName,(string)$dbHost);
$input=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);
$target=getenv('TENDERCRM_TEST_RESTORE_DB');
if(!is_string($target)||!preg_match('/^tendercrm_qa_[A-Za-z0-9_]+$/D',$target)||$target===$dbName)throw new RuntimeException('Explicit separate loopback QA restore database required');
$targetPdo=new PDO('mysql:host='.$dbHost.';port='.$dbPort.';dbname='.$target.';charset=utf8mb4',$dbUser,$dbPass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
// Restoration must preserve TIMESTAMP values even on a host using another zone.
$targetPdo->exec("SET time_zone='-05:00'");
$sql=$input['sql']??'';if(!is_string($sql)||!str_starts_with($sql,'-- TenderCRM consistent SQL backup'))throw new RuntimeException('Expected application-generated QA backup');
if(!preg_match('/^-- TENDERCRM_AUDIT_HIGHWATER=(\d+)$/m',$sql,$auditHeader))throw new RuntimeException('Backup audit snapshot bound missing');
$auditHighwater=(int)$auditHeader[1];
// Parse statements without splitting semicolons inside quoted field values or comments.
$statement='';$quote=null;$comment=null;$length=strlen($sql);$executed=0;
for($i=0;$i<$length;$i++){
 $c=$sql[$i];$next=$sql[$i+1]??'';
 if($comment==='line'){if($c==="\n"){$comment=null;$statement.="\n";}continue;}
 if($comment==='block'){if($c==='*'&&$next==='/'){$comment=null;$i++;}continue;}
 if($quote!==null){$statement.=$c;if($c==='\\'&&$i+1<$length){$statement.=$sql[++$i];continue;}if($c===$quote){if($next===$quote){$statement.=$sql[++$i];}else $quote=null;}continue;}
 if($c==='-'&&$next==='-'){$comment='line';$i++;continue;}if($c==='/'&&$next==='*'){$comment='block';$i++;continue;}
 if(in_array($c,["'",'"','`'],true)){$quote=$c;$statement.=$c;continue;}
 if($c===';'){if(trim($statement)!==''){$targetPdo->exec($statement);$executed++;}$statement='';}else $statement.=$c;
}
if(trim($statement)!=='')$targetPdo->exec($statement);
$pdo->exec("SET time_zone='+00:00'");$targetPdo->exec("SET time_zone='+00:00'");
$tables=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);$counts=[];$digests=[];
$targetTables=$targetPdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);sort($tables);sort($targetTables);if($tables!==$targetTables)throw new RuntimeException('Restored table set differs');
$digest=static function(PDO $connection,string $table,string $where=''):string{$context=hash_init('sha256');$q=$connection->query("SELECT * FROM `$table` $where ORDER BY id");while($row=$q->fetch(PDO::FETCH_ASSOC)){ksort($row);$row=array_map(static fn($value)=>$value===null?null:(string)$value,$row);hash_update($context,json_encode($row,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n");}return hash_final($context);};
foreach($tables as $table){if(!preg_match('/^[A-Za-z0-9_]+$/',$table))throw new RuntimeException('Unexpected table');$where=$table==='audit_events'?'WHERE id<='.$auditHighwater:'';if($table==='audit_events'&&(int)$targetPdo->query('SELECT COALESCE(MAX(id),0) FROM audit_events')->fetchColumn()!==$auditHighwater)throw new RuntimeException('Restored audit bound differs from snapshot header');$a=(int)$pdo->query("SELECT COUNT(*) FROM `$table` $where")->fetchColumn();$b=(int)$targetPdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();if($a!==$b)throw new RuntimeException('Restored row count differs for '.$table);$counts[$table]=$b;$original=$digest($pdo,$table,$where);$restored=$digest($targetPdo,$table);if(!hash_equals($original,$restored))throw new RuntimeException('Restored contents differ for '.$table);$digests[$table]=$restored;}
echo json_encode(['restored'=>true,'tables'=>count($tables),'statements'=>$executed,'counts'=>$counts,'logical_digests'=>$digests,'contents_match'=>true,'audit_snapshot_highwater'=>$auditHighwater,'audit_prefix_fully_verified'=>true],JSON_THROW_ON_ERROR);
