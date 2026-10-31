<?php
require_once __DIR__ . '/config.php';
if(!is_string($_GET['file']??null))app_abort(400,'Недопустимый документ');
try{$relative=normalize_document_path($_GET['file']);}catch(InvalidArgumentException $e){app_abort(400,'Недопустимый документ');}
$section=explode('/',$relative)[0];requireAction($section,'read');
$fields=['tenders'=>['tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'],'contracts'=>['dokumenty'],'bank_guarantees'=>['dokumenty'],'commercial_offers'=>['dokumenty']];
if(!isset($fields[$section]))app_abort(404);
$attached=false;
if(isset($_GET['event'])||isset($_GET['record'])){
    $event=filter_var($_GET['event']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    $record=filter_var($_GET['record']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if(!$event||!$record)app_abort(400,'Некорректная историческая привязка');
    $stmt=$pdo->prepare('SELECT before_data,after_data FROM audit_events WHERE id=? AND section=? AND record_id=?');$stmt->execute([$event,$section,$record]);
    if($row=$stmt->fetch(PDO::FETCH_ASSOC))foreach(['before_data','after_data'] as $column){$snapshot=json_decode((string)($row[$column]??''),true);if(is_array($snapshot)&&isset(audit_snapshot_paths($section,$snapshot)[$relative]))$attached=true;}
}else{
    foreach($fields[$section] as $field){
        $needle=strtr(basename($relative),['='=>'==','%'=>'=%','_'=>'=_']);$encoded=strtr(rawurlencode(basename($relative)),['='=>'==','%'=>'=%','_'=>'=_']);
        $stmt=$pdo->prepare("SELECT `$field` FROM `$section` WHERE `$field` LIKE ? ESCAPE '=' OR `$field` LIKE ? ESCAPE '='");$stmt->execute(['%'.$needle.'%','%'.$encoded.'%']);
        while(($raw=$stmt->fetchColumn())!==false){$paths=json_decode((string)$raw,true);if(!is_array($paths))$paths=preg_split('/[,|]/',(string)$raw);
            foreach($paths as $path){if(!is_string($path))continue;try{if(normalize_document_path(trim($path))===$relative){$attached=true;break 3;}}catch(InvalidArgumentException $e){}}
        }
    }
}
if(!$attached)app_abort(404,'Документ не найден');
$root=realpath(storage_path());$file=realpath(storage_path($relative));
if(!$root||!$file||!str_starts_with(str_replace('\\','/',$file),rtrim(str_replace('\\','/',$root),'/').'/')||!is_file($file)||!is_readable($file))app_abort(404,'Документ не найден');
$handle=fopen($file,'rb');if(!$handle)app_abort(404,'Документ недоступен');$stat=fstat($handle);
if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="document"; filename*=UTF-8\'\''.rawurlencode(basename($relative)));header('Content-Length: '.$stat['size']);header('Cache-Control: private, no-store');
if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')fpassthru($handle);fclose($handle);exit;
