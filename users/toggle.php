<?php
declare(strict_types=1);
require_once __DIR__.'/../config.php';requireAction('settings','write');require_once __DIR__.'/../app/accounts.php';
$id=account_positive_id($_POST['id']??$_GET['id']??null);if($id===null)app_abort(400,'Некорректный ID пользователя.');
$result=account_change_access($pdo,$id,$_POST,'toggle');
if(isset($result['errors']))account_action_error($result['errors'],$result['status']);
$_SESSION['success']='Состояние доступа изменено.';header('Location: '.$baseUrl.'/settings.php?tab=users',true,303);exit;
