<?php
declare(strict_types=1);
require __DIR__.'/qa_guard.php';
$checks=0;
foreach([
    ['testing','tendercrm_qa_ci','127.0.0.1',true],
    ['testing','tendercrm_qa_next_20261031','localhost',true],
    ['testing','tendercrm_qa_release040_main','::1',true],
    ['testing','tendercrm_qa_release040_main','LOCALHOST',true],
    ['production','tendercrm_qa_ci','127.0.0.1',false],
    ['testing','tendercrm','127.0.0.1',false],
    ['testing','production_qa_customer','127.0.0.1',false],
    ['testing','tendercrm_qa_','127.0.0.1',false],
    ['testing','tendercrm_qa_ci;DROP','127.0.0.1',false],
    ['testing',"tendercrm_qa_ci\n",'127.0.0.1',false],
    ['testing','tendercrm_qa_ci','db.example.invalid',false],
    ['testing','tendercrm_qa_ci','10.0.0.1',false],
    ['testing','tendercrm_qa_ci','',false],
] as [$environment,$database,$host,$allowed]){
    ++$checks;
    if(test_qa_environment_allowed($environment,$database,$host)!==$allowed)throw new RuntimeException('QA boundary regression');
}
echo json_encode(['status'=>'passed','checks'=>$checks,'database_used'=>false],JSON_THROW_ON_ERROR).PHP_EOL;
