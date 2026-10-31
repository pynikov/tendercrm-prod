<?php
declare(strict_types=1);
require __DIR__.'/config.php';
$path=$pdo->query("SELECT value FROM app_settings WHERE `key`='favicon_file'")->fetchColumn();
if(!is_string($path)||!preg_match('~^branding/favicon_[a-f0-9]+\.(png|jpg|gif)$~',$path)||!is_file(storage_path($path))){header('Location: '.$baseUrl.'/favicon.png',true,302);exit;}
$base=realpath(storage_path('branding'));$file=realpath(storage_path($path));
if(!$base||!$file||is_link(storage_path('branding'))||is_link(storage_path($path))||!str_starts_with(str_replace('\\','/',$file),rtrim(str_replace('\\','/',$base),'/').'/'))app_abort(404,'Значок не найден');
$mime=['png'=>'image/png','jpg'=>'image/jpeg','gif'=>'image/gif'][pathinfo($path,PATHINFO_EXTENSION)];
header('Content-Type: '.$mime);header('X-Content-Type-Options: nosniff');header('Content-Length: '.filesize(storage_path($path)));readfile(storage_path($path));
