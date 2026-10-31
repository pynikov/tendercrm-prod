<?php
declare(strict_types=1);
/** Test-only boundary; import never connects or changes the environment. */
function test_qa_environment_allowed(string $environment,string $database,string $host):bool {
    return $environment==='testing'&&preg_match('/^tendercrm_qa_[A-Za-z0-9_]+$/D',$database)===1
        &&in_array(strtolower($host),['localhost','127.0.0.1','::1'],true);
}
function require_test_qa_environment(?string $database=null,?string $host=null):void {
    if(PHP_SAPI!=='cli'||!test_qa_environment_allowed((string)getenv('TENDERCRM_ENV'),
        $database??(string)getenv('TENDERCRM_DB_NAME'),$host??(string)getenv('TENDERCRM_DB_HOST'))){
        throw new RuntimeException('Explicit testing environment and isolated loopback tendercrm_qa_ database required');
    }
}
