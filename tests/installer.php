<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/installer.php';
require dirname(__DIR__).'/app/demo_seed.php';
$checks=0;$root=sys_get_temp_dir().'/tender-installer-unit-'.bin2hex(random_bytes(10));mkdir($root,0700);mkdir($root.'/public',0700);mkdir($root.'/public/resources',0700);$public=$root.'/public';
$saved=[];foreach(['TENDERCRM_ENV_FILE','TENDERCRM_DB_NAME','TENDERCRM_DB_USER','TENDERCRM_DB_PASS'] as $key){$saved[$key]=getenv($key);putenv($key);}
$ok=static function(bool $condition,string $label)use(&$checks):void{if(!$condition)throw new RuntimeException($label);$checks++;};
$reject=static function(callable $fn,string $label)use($ok):void{try{$fn();}catch(Throwable $e){$ok(true,$label);return;}$ok(false,$label);};
try{
 $ok(TenderInstaller::requiresSetup($public),'fresh setup');
 foreach(['TENDERCRM_DB_NAME','TENDERCRM_DB_USER','TENDERCRM_DB_PASS','TENDERCRM_ENV_FILE'] as $key){putenv($key.'=direct-configured');$ok(!TenderInstaller::requiresSetup($public),'direct env configured '.$key);putenv($key);}
 putenv('TENDERCRM_DB_PASS=');if(getenv('TENDERCRM_DB_PASS')!==false)$ok(!TenderInstaller::requiresSetup($public),'observable empty password still configured');else $ok(PHP_OS_FAMILY==='Windows','Windows removes empty environment variable');putenv('TENDERCRM_DB_PASS');
 putenv('TENDERCRM_ENV_FILE='.$root.'/missing.env');$ok(!TenderInstaller::requiresSetup($public),'explicit missing env cannot restart wizard');putenv('TENDERCRM_ENV_FILE');
 $hash=TenderInstaller::administrator('my.admin','TwelveBytes!Aa','TwelveBytes!Aa');$ok(password_verify('TwelveBytes!Aa',$hash),'administrator password');$ok(password_get_info($hash)['options']['cost']===12,'bcrypt12');
 $long=str_repeat('Ж',36);$ok(password_verify($long,TenderInstaller::administrator('owner',$long,$long)),'72 utf8 bytes');
 foreach(['short',str_repeat('a',73),"ValidPassword\0suffix",str_repeat(' ',12)] as $password)$reject(fn()=>TenderInstaller::administrator('owner',$password,$password),'bad password');
 $reject(fn()=>TenderInstaller::administrator('bad space','TwelveBytes!Aa','TwelveBytes!Aa'),'bad username');$reject(fn()=>TenderInstaller::administrator('owner','TwelveBytes!Aa','different'),'mismatch');
 TenderInstaller::publish($root.'/external.env',"TENDERCRM_DB_PASS=\"a'b\\c\"\n");$before=file_get_contents($root.'/external.env');$reject(fn()=>TenderInstaller::publish($root.'/external.env','overwritten'),'no overwrite');$ok(file_get_contents($root.'/external.env')===$before,'existing env exact');
 file_put_contents($public.'/resources/install.lock',json_encode(['installation_id'=>str_repeat('a',32),'phase'=>'complete']));
 file_put_contents($public.'/resources/installed.json',json_encode(['env_file'=>$root.'/external.env','installation_id'=>str_repeat('a',32),'version'=>'0.4.0']));$ok(TenderInstaller::installedEnvironment($public)===$root.'/external.env','external locator');$ok(!TenderInstaller::requiresSetup($public),'locator prevents setup');
 file_put_contents($public.'/resources/installed.json',json_encode(['env_file'=>$root.'/external.env','installation_id'=>str_repeat('a',32),'version'=>'0.4.0','extra'=>1]));$reject(fn()=>TenderInstaller::installedEnvironment($public),'locator exactkeys');unlink($public.'/resources/installed.json');
 $inside=TenderInstallStorage::prepare($public);$ok(TenderInstallStorage::isInsidePath($public,$inside),'fixed protected path');$reject(fn()=>TenderInstallStorage::assertInside($public,$inside),'cannot trust unverified folder');$reject(fn()=>TenderInstallStorage::isInsidePath($public,$inside.'/../private')?:throw new RuntimeException('bad path'),'path traversal');
 $envelope=TenderInstallStorage::envelope(['STORAGE_MODE'=>'protected','STORAGE_DIR'=>$inside,'DB_PASS'=>'quoted"pass\\value']);$ok(str_starts_with($envelope,"<?php\nhttp_response_code(404);"),'inert envelope');$ok(!str_contains($envelope,'quoted"pass'),'no plaintext password envelope');
 $schema=file_get_contents(dirname(__DIR__).'/database/schema.sql');$ok(substr_count($schema,'CREATE TABLE `')===16,'clean schema16');$ok(!preg_match('/^INSERT\s+INTO/im',$schema),'no imported rows');
 $pdf=(new ReflectionMethod(TenderDemoSeed::class,'pdf'))->invoke(null,'Demo specification',['Quantity: 12 devices','Delivery: 30 days']);$ok(str_starts_with($pdf,'%PDF-1.4')&&str_contains($pdf,'xref')&&str_ends_with($pdf,"%%EOF\n"),'real pdf structure');
 $zip=(new ReflectionMethod(TenderDemoSeed::class,'zip'))->invoke(null,'specification.pdf',$pdf);$ok(str_starts_with($zip,"PK\x03\x04")&&str_contains($zip,$pdf)&&str_contains($zip,"PK\x05\x06"),'portable zip');$ok(unpack('vdate',substr($zip,12,2))['date']===33,'valid deterministic DOS date 1980-01-01');
 echo json_encode(['status'=>'passed','checks'=>$checks,'database_used'=>false,'passwords_printed'=>false],JSON_THROW_ON_ERROR).PHP_EOL;
}finally{
 foreach($saved as $key=>$value)putenv($value===false?$key:$key.'='.$value);
 // Exact owned tree, never caller-supplied or a product directory.
 if(realpath(dirname($root))!==realpath(sys_get_temp_dir())||!preg_match('/^tender-installer-unit-[a-f0-9]{20}$/D',basename($root))||is_link($root))throw new RuntimeException('cleanup scope');
 $files=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($files as $file){if($file->isDir()&&!$file->isLink())rmdir($file->getPathname());else unlink($file->getPathname());}rmdir($root);
}
