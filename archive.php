<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/app/business_helpers.php';
$section=$_POST['section']??'';$action=$_POST['action']??'restore';
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if(!is_string($section)||!business_fields($section)||!$id||!in_array($action,['archive','restore'],true))app_error_page(422,'Некорректная операция архива.');
requireAction($section,'delete');
try{
    business_archive($pdo,$section,(int)$id,$_POST,$action==='restore');
    $_SESSION['success']=$action==='restore'?'Запись восстановлена из архива. Доступ сотрудника к системе включается отдельно.':'Запись перемещена в архив. Документы и история сохранены.';
    header('Location: '.business_return_url($section),true,303);exit;
}catch(BusinessConflictException $e){app_error_page(409,implode(' ',array_values($e->fields)));}
catch(BusinessValidationException $e){app_error_page(422,implode(' ',array_values($e->fields)));}
catch(Throwable $e){error_log('TenderCRM archive operation failed.');app_error_page(409,'Операция архива не выполнена. Проверьте связанные учетные записи и повторите запрос.');}
