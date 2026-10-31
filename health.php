<?php
declare(strict_types=1);
define('TENDERCRM_HEALTH_REQUEST',true);
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');
if(!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){http_response_code(405);header('Allow: GET, HEAD');exit;}
try{
    require __DIR__.'/config.php';
    $database=(int)$pdo->query('SELECT 1')->fetchColumn()===1;
    $storage=is_dir(storage_path())&&is_writable(storage_path());
    $free=disk_free_space(storage_path());$space=$free!==false&&$free>=50*1024*1024;
    $ok=$database&&$storage&&$space;http_response_code($ok?200:503);
    if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')echo json_encode(['status'=>$ok?'ok':'unavailable']);
}catch(Throwable $e){error_log('TenderCRM health check failed: '.get_class($e));http_response_code(503);if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')echo '{"status":"unavailable"}';}
