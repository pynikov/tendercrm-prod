<?php
declare(strict_types=1);
require dirname(__DIR__).'/app/dashboard.php';
$path=sys_get_temp_dir().'/tendercrm-monitor-state-'.bin2hex(random_bytes(8)).'.json';
$previous=getenv('TENDERCRM_MONITOR_STATUS');putenv('TENDERCRM_MONITOR_STATUS='.$path);$checks=0;
$assert=static function(bool $condition)use(&$checks):void{if(!$condition)throw new RuntimeException('Monitor status regression');$checks++;};
try {
    $assert(dashboard_monitor_status()===null);
    $status=['ok'=>true,'checked_at'=>date(DATE_ATOM),'checks'=>[]];file_put_contents($path,json_encode($status));
    $loaded=dashboard_monitor_status();$assert($loaded===$status);$assert(!dashboard_monitor_is_stale($loaded));
    $status['checked_at']=date(DATE_ATOM,time()-3600);file_put_contents($path,json_encode($status));$assert(dashboard_monitor_is_stale(dashboard_monitor_status()));
    $status['checked_at']=date(DATE_ATOM,time()+3600);$assert(dashboard_monitor_is_stale($status));
    foreach(['{bad',json_encode(['ok'=>true,'checked_at'=>'not-a-date','checks'=>[]]),json_encode(['ok'=>'yes','checked_at'=>date(DATE_ATOM),'checks'=>[]]),json_encode(['ok'=>true,'checked_at'=>date(DATE_ATOM)])]as $raw){file_put_contents($path,$raw);$assert(dashboard_monitor_status()===null);}
    echo json_encode(['status'=>'passed','checks'=>$checks,'database'=>false],JSON_THROW_ON_ERROR).PHP_EOL;
} finally {if(is_file($path))unlink($path);if($previous===false)putenv('TENDERCRM_MONITOR_STATUS');else putenv('TENDERCRM_MONITOR_STATUS='.$previous);}
