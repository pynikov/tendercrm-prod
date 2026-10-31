<?php
// Maintainer-only PHP server router; works with an extracted hosting ZIP root.
$root=realpath((string)($_SERVER['DOCUMENT_ROOT']??''));$path=rawurldecode((string)parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH));
$deny=static function():never{http_response_code(404);header('Content-Type: text/plain; charset=utf-8');exit('Not found');};
if(!$root||str_contains($path,'\\')||preg_match('~(?:^|/)(?:\.|\.\.|\.[^/]+)(?:/|$)|[\x00-\x1f]~',$path))$deny();
$relative=ltrim($path,'/');if($relative==='')$relative='index.php';
if(preg_match('~^(?:app|resources|var|tests|database|deploy|bin|node_modules)(?:/|$)~i',$relative))$deny();
$file=realpath($root.'/'.$relative);$prefix=rtrim(str_replace('\\','/',$root),'/').'/';if(!$file||!is_file($file)||!str_starts_with(str_replace('\\','/',$file),$prefix))$deny();
if(preg_match('/^storage-check-[a-f0-9]{24}\.txt$/D',$relative))return false;
if(str_ends_with($relative,'.php')){
 $roots=['index.php','install.php','login.php','logout.php','instruction.php','settings.php','download.php','download_backup.php','sync_executors.php','fix-permissions.php','favicon.php','health.php','profile.php','history.php','archive.php'];
 if(!in_array($relative,$roots,true)&&!preg_match('~^(?:tenders|customers|executors|contracts|bank_guarantees|commercial_offers|responsible_persons)/(?:index|create|edit|delete|card|card_print|search_customers|search_platforms|customer_search)\.php$~D',$relative)&&!preg_match('~^users/(?:add|edit|delete|toggle)\.php$~D',$relative)&&!in_array($relative,['settings/dict_handler.php','settings/check_orphaned_files.php','settings/clean_orphaned_files.php'],true))$deny();
 return false;
}
if(!preg_match('/\.(?:css|js|png|jpe?g|gif|ico|webp|woff2?|ttf|svg)$/iD',$relative))$deny();return false;
