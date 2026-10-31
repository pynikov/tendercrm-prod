<?php
declare(strict_types=1);
require dirname(__DIR__).'/app/business_helpers.php';
$checks=0;
function foundation_check(bool $condition,string $message):void{global $checks;if(!$condition)throw new RuntimeException($message);$checks++;}
$_SESSION=['user'=>['id'=>1,'role'=>'Пользователь','access_customers'=>1,'access_customers_write'=>0,'access_customers_delete'=>1]];
foundation_check(hasAction('customers','read')&&!hasAction('customers','write')&&hasAction('customers','delete'),'Independent read/write/delete');
foundation_check(hasAction('responsible_persons','delete'),'Contacts inherit customer action');
foundation_check(!hasAction('settings','read')&&!hasAction('users','write'),'User cannot administer accounts');
$_SESSION['user']['access_customers']=0;foundation_check(!hasAction('customers','delete'),'Write/delete cannot bypass absent read');
foreach(['Администратор','Руководитель'] as $role){$_SESSION['user']=['role'=>$role];foreach(['read','write','delete'] as $action)foundation_check(hasAction('contracts',$action),'Privileged business action');foundation_check(hasAction('settings','read')===($role==='Администратор'),'Manager cannot administer');}
$_SESSION['user']=['role'=>'Администратор','is_read_only'=>1];foundation_check(hasAction('customers','read')&&!hasAction('customers','write')&&!hasAction('customers','delete'),'Readonly precedes admin bypass');foundation_check(hasAction('profile','write'),'Readonly user can manage own password');
putenv('TENDERCRM_READ_ONLY_DEMO=1');foundation_check(!hasAction('profile','write')&&!hasAction('customers','write'),'Global demo forbids even profile writes');putenv('TENDERCRM_READ_ONLY_DEMO');
foundation_check(!hasAction('unknown','read')&&!hasAction('customers','unknown'),'Unknown action/section fail closed');
$_SESSION['user']=['role'=>'Администратор'];$GLOBALS['baseUrl']='https://crm.example.test';
foundation_check(business_return_url('tenders','https://crm.example.test/tenders/index.php?filter_nomer=0&page=2&per_page=200')==='https://crm.example.test/tenders/index.php?filter_nomer=0&page=2&per_page=25','Safe return retains scalar filters and caps size');
foreach(['https://evil.invalid/tenders/index.php','//evil.invalid/tenders/index.php','/tenders/../config.php','/tenders/%2e%2e/config.php',"/tenders/index.php\r\nX:bad",'/tenders/edit.php?id=1',['x']] as $bad)foundation_check(business_return_url('tenders',$bad)==='https://crm.example.test/tenders/index.php','Return URL confinement');
$safe=business_return_url('customers','/customers/index.php?filter_name=demo&filter_inn[]=1&csrf_token=bad&return_to=x');foundation_check($safe==='https://crm.example.test/customers/index.php?filter_name=demo','Arrays/secrets/recursive return excluded');
$longContext='/customers/index.php?'.http_build_query(['filter_name'=>str_repeat('Ж',200),'page'=>'2']);
$_GET=['return_to'=>$longContext,'filter_name'=>str_repeat('Ж',500)];business_validate_filters();foundation_check(strlen($longContext)>500&&str_contains(business_return_url('customers',$longContext),'page=2'),'Long encoded Unicode context accepted without weakening normal500-char filters');$_GET=[];
foreach([['filter_name'=>str_repeat('Ж',501)],['return_to'=>['bad']],['return_to'=>str_repeat('x',8001)]] as $badQuery){
    $code='require '.var_export(dirname(__DIR__).'/app/business_helpers.php',true).';$_GET=json_decode('.var_export(json_encode($badQuery,JSON_THROW_ON_ERROR),true).',true);business_validate_filters();echo "UNREACHABLE";';
    $process=proc_open([PHP_BINARY,'-r',$code],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($process))throw new RuntimeException('Filter fixture process unavailable');fclose($pipes[0]);$html=stream_get_contents($pipes[1]);$stderr=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($process);
    foundation_check($exit===0&&str_contains($html,'400')&&!str_contains($html,'UNREACHABLE')&&$stderr==='','Oversize regularfilter/scalar/8000-byte context guards remain closed');
}
$redacted=audit_safe_data(['id'=>2,'password'=>'secret','parol_ispolnitelya'=>'secret','csrf_token'=>'secret','nested'=>['auth_token'=>'secret','role'=>'Пользователь'],'dokumenty'=>'["contracts/dogovora/test.pdf"]']);foundation_check(!isset($redacted['password'],$redacted['parol_ispolnitelya'],$redacted['csrf_token'],$redacted['nested']['auth_token'])&&$redacted['nested']['role']==='Пользователь'&&isset($redacted['dokumenty']),'Audit strips credentials recursively and retains document metadata');
$paths=audit_snapshot_paths('contracts',['dokumenty'=>json_encode(['contracts/dogovora/a.pdf','../.env','commercial_offers/docs/wrong.pdf'])]);foundation_check(array_keys($paths)===['contracts/dogovora/a.pdf'],'History references canonical and section confined');
foundation_check(str_contains(historical_document_url('contracts',2,3,'contracts/dogovora/a.pdf'),'event=3&record=2'),'Historical URL binds event and record');
foreach([null,[],0,-1,'bad','1.5'] as $bad){try{business_expected_revision(['_revision'=>$bad]);throw new RuntimeException('Invalid revision accepted');}catch(BusinessValidationException $e){foundation_check(isset($e->fields['_revision']),'Invalid revision reports field');}}
foundation_check(business_expected_revision(['_revision'=>'2'])===2,'Scalar revision parsed');
try{business_assert_revision(['revision'=>2],['_revision'=>1]);throw new RuntimeException('Stale revision accepted');}catch(BusinessConflictException $e){foundation_check(isset($e->fields['conflict']),'Stale edit preserves conflict contract');}
$dummy=password_get_info(login_dummy_hash());$hash=app_password_hash('Synthetic policy probe');$policy=password_get_info($hash);foundation_check($dummy['algoName']==='bcrypt'&&$dummy['options']['cost']===12&&$policy['options']['cost']===12,'Fixed bcrypt12 dummy and real policy');
foundation_check(!app_password_needs_rehash($hash),'Bcrypt12 is never downgraded by older PHP defaults');
foundation_check(app_password_needs_rehash(password_hash('Legacy policy probe',PASSWORD_BCRYPT,['cost'=>10])),'Legacy bcrypt10 upgrades to12');
foundation_check(!app_password_needs_rehash(password_hash('Stronger policy probe',PASSWORD_BCRYPT,['cost'=>13])),'Stronger bcrypt is not downgraded');
try{app_password_hash("Synthetic\0password");throw new RuntimeException('NUL password accepted');}catch(InvalidArgumentException $e){foundation_check(true,'NUL rejected before bcrypt ValueError');}
echo json_encode(['status'=>'passed','checks'=>$checks,'database'=>false],JSON_THROW_ON_ERROR).PHP_EOL;
