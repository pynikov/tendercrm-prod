<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
try{
 require dirname(__DIR__).'/config.php';
 require_once dirname(__DIR__).'/app/installer.php';
 $input=json_decode(stream_get_contents(STDIN),true,32,JSON_THROW_ON_ERROR);
 if(!is_array($input)||!is_string($input['username']??null)||!is_string($input['password']??null))throw new InvalidArgumentException('Provide username and password JSON on stdin.');
 $hash=TenderInstaller::administrator($input['username'],$input['password'],$input['password']);
 $result=TenderInstaller::installDatabase($pdo,dirname(__DIR__),$input['username'],$hash,false,storage_path());
 echo "Installed. One administrator created; no demo accounts or real records imported.\n";
}catch(Throwable $error){fwrite(STDERR,"Installation stopped. Check PHP extensions, empty database and private storage; credentials are never printed. Existing data is not overwritten.\n");exit(2);}
