<?php
declare(strict_types=1);
require_once __DIR__.'/../config.php';if(($_SERVER['REQUEST_METHOD']??'GET')==='POST')requireAction('settings','write');else requireAccess('settings');require_once __DIR__.'/../app/accounts.php';
$errors=[];$record=['role'=>'Пользователь'];
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'){$employeeId=filter_var($_GET['executor_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if($employeeId)$record['executor_id']=$employeeId;}
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){$record=account_form_record(['role'=>'Пользователь'],$_POST);$result=account_save($pdo,$_POST);$errors=$result['errors']??[];if(!$errors){$_SESSION['success']='Учётная запись создана.';header('Location: '.$baseUrl.'/settings.php?tab=users',true,303);exit;}}
$employees=$pdo->query("SELECT id,fio_ispolnitelya FROM executors WHERE status='Работает' AND archived_at IS NULL AND record_state='active' ORDER BY fio_ispolnitelya,id")->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__.'/../header.php';account_form($record,$errors,true,$employees);require_once __DIR__.'/../footer.php';
