<?php
declare(strict_types=1);
/** Pure session-policy matrix. No bootstrap, PDO connection, files or HTTP writes. */
require_once dirname(__DIR__).'/app/security.php';
$checks=0;
$original=[];
foreach(['TENDERCRM_READ_ONLY_DEMO','TENDERCRM_PUBLIC_DEMO_ACCOUNTS'] as $name)$original[$name]=getenv($name);
$_SESSION=[];
function demo_check(bool $value,string $label):void {
    global $checks;
    ++$checks;
    if(!$value)throw new RuntimeException('Public demo policy: '.$label);
}
function demo_flags(string $readonly,string $public):void {
    putenv('TENDERCRM_READ_ONLY_DEMO='.$readonly);
    putenv('TENDERCRM_PUBLIC_DEMO_ACCOUNTS='.$public);
}
$business=['tenders','customers','executors','contracts','bank_guarantees','commercial_offers','responsible_persons'];
try{
    foreach([['0','0'],['1','0'],['0','1'],['1','1']] as [$readonly,$public]){
        demo_flags($readonly,$public);
        $_SESSION=['user'=>['id'=>999999,'role'=>'Пользователь','is_read_only'=>1,'access_tenders'=>1]];
        $preview=$readonly==='1'&&$public==='1';
        demo_check(is_public_demo()===$preview,'both exact flags enable the public mode');
        demo_check(hasFormAccess('tenders')===$preview,'readonly reader previews forms only when both flags are enabled');
        demo_check(!hasFormAccess('customers'),'preview does not add an unreadable section');
        demo_check(!hasAction('tenders','write')&&!hasAction('tenders','delete'),'preview never grants mutation permissions');
    }
    foreach([['true','1'],['1','true'],['01','1'],['1','01'],['','1'],['1','']] as [$readonly,$public]){
        demo_flags($readonly,$public);
        $_SESSION=['user'=>['id'=>999999,'role'=>'Пользователь','is_read_only'=>1,'access_tenders'=>1]];
        demo_check(!is_public_demo()&&!hasFormAccess('tenders'),'truthy strings do not enable public preview');
    }
    demo_flags('1','1');
    foreach(['Администратор','Руководитель','Пользователь'] as $role){
        $_SESSION=['user'=>['id'=>999999,'role'=>$role,'is_read_only'=>0,'access_tenders'=>1]];
        $before=$_SESSION;
        foreach($business as $section){
            $allowed=$role!=='Пользователь'||$section==='tenders';
            demo_check(hasAction($section,'read')===$allowed&&hasFormAccess($section)===$allowed,
                'form preview preserves role-specific section reads');
            demo_check(!hasAction($section,'write')&&!hasAction($section,'delete'),
                'global readonly wins over every role and action');
        }
        demo_check(hasFormAccess('settings')===($role==='Администратор')&&hasFormAccess('users')===($role==='Администратор'),
            'administrative form previews do not add administrative reads');
        demo_check(!hasAction('settings','write')&&!hasAction('users','delete')&&!hasAction('profile','write'),
            'public demo blocks administrative and own-password writes');
        demo_check($_SESSION===$before,'policy evaluation does not mutate session flags or grants');
    }
    $_SESSION=[];
    foreach([...$business,'settings','profile'] as $section){
        demo_check(!hasFormAccess($section)&&!hasAction($section,'read'),'public preview still requires authentication');
    }
    demo_flags('0','0');
    foreach(['Администратор','Руководитель','Пользователь'] as $role){
        foreach([0,1] as $readonly){
            $_SESSION=['user'=>['id'=>999999,'role'=>$role,'is_read_only'=>$readonly,
                'access_tenders'=>1,'access_tenders_write'=>1,'access_tenders_delete'=>0]];
            demo_check(hasAction('tenders','read')&&hasFormAccess('tenders')===($readonly===0),
                'ordinary roles retain existing readonly/write form behavior');
            demo_check(hasAction('tenders','delete')===($readonly===0&&$role!=='Пользователь'),
                'ordinary granular delete flags remain authoritative');
            demo_check(hasAction('profile','write'),'ordinary readonly account can change its own password');
        }
    }
    $_SESSION=['user'=>['id'=>999999,'role'=>'Пользователь','is_read_only'=>0,
        'access_tenders'=>1,'access_tenders_write'=>0,'access_tenders_delete'=>1]];
    demo_check(!hasFormAccess('tenders')&&hasAction('tenders','delete'),'delete-only access does not accidentally grant normal form editing');
    demo_flags('1','1');
    demo_check(!hasFormAccess('not_a_section')&&!hasAction('tenders','invalid'),'unknown sections and actions are rejected');
    echo json_encode(['status'=>'passed','checks'=>$checks,'database_used'=>false,'http_requests'=>0,
        'session_policy_only'=>true],JSON_THROW_ON_ERROR).PHP_EOL;
}finally{
    foreach($original as $name=>$value)putenv($value===false?$name:$name.'='.$value);
    $_SESSION=[];
}
