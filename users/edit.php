<?php
declare(strict_types=1);
require_once __DIR__.'/../config.php';if(($_SERVER['REQUEST_METHOD']??'GET')==='POST')requireAction('settings','write');else requireAccess('settings');require_once __DIR__.'/../app/accounts.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id)app_abort(400,'Некорректный ID пользователя.');
$q=$pdo->prepare('SELECT * FROM users WHERE id=?');$q->execute([$id]);$record=$q->fetch(PDO::FETCH_ASSOC);if(!$record)app_abort(404,'Пользователь не найден.');$errors=[];
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){$result=account_save($pdo,$_POST,$id);$errors=$result['errors']??[];if(!$errors){if($result['self_changed']){destroy_login_session();header('Location: '.$baseUrl.'/',true,303);exit;}$_SESSION['success']='Учётная запись обновлена.';header('Location: '.$baseUrl.'/settings.php?tab=users',true,303);exit;}$record=account_form_record($record,$_POST);}
$q=$pdo->prepare('SELECT id,fio_ispolnitelya FROM executors WHERE archived_at IS NULL OR id=? ORDER BY fio_ispolnitelya,id');$q->execute([(int)($record['executor_id']??0)]);$employees=$q->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__.'/../header.php';account_form($record,$errors,false,$employees);require_once __DIR__.'/../footer.php';
