<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/maintenance.php';
requireAccess('settings');
try {
    $input = json_decode(file_get_contents('php://input'), true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($input)) json_response(['success'=>false,'error'=>'Некорректный запрос.'],400);
    $action=$input['action']??''; $table=$input['table']??'';
    $map=['dict_tip_zakupki'=>'tip_zakupki','dict_status_zayavki'=>'status_zayavki','dict_rezultat'=>'rezultat','dict_sposob_opredeleniya'=>'sposob_opredeleniya_pobeditelya','trade_platforms'=>'torgovaya_ploshchadka_id'];
    if (!is_string($table) || !isset($map[$table]) || !in_array($action,['add','update','toggle','delete'],true)) json_response(['success'=>false,'error'=>'Недопустимая операция или справочник.'],400);
    $id=filter_var($input['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if ($action!=='add'&&!$id) json_response(['success'=>false,'error'=>'Некорректный ID.'],400);
    $name=$input['name']??'';
    if (in_array($action,['add','update'],true)&&(!is_string($name)||trim($name)===''||mb_strlen($name)>255||preg_match('/[\x00-\x1f]/',$name))) json_response(['success'=>false,'error'=>'Название должно содержать от 1 до 255 символов.'],422);
    $name=is_string($name)?trim($name):'';
    $order=filter_var($input['sort_order']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>1000000]]);
    if ($action==='update'&&$order===false) json_response(['success'=>false,'error'=>'Порядок должен быть числом от 0 до 1000000.'],422);
    $active=$input['is_active']??null;
    $hasTerminal=in_array($table,['dict_status_zayavki','dict_rezultat'],true);
    $terminal=$input['is_terminal']??null;
    if($hasTerminal&&$terminal!==null&&!in_array($terminal,[0,1,'0','1'],true))json_response(['success'=>false,'error'=>'Некорректный признак завершения.'],422);
    if ($action==='toggle'&&!in_array($active,[0,1,'0','1'],true)) json_response(['success'=>false,'error'=>'Некорректный статус.'],422);
    $pdo->beginTransaction();
    $old=null;
    if($action!=='add'){
        $stmt=$pdo->prepare("SELECT * FROM `$table` WHERE id=? FOR UPDATE");$stmt->execute([$id]);$old=$stmt->fetch();
        if(!$old){$pdo->rollBack();json_response(['success'=>false,'error'=>'Запись не найдена.'],404);}
    }
    if($action==='delete'||($action==='update'&&$old['name']!==$name)){
        $field=$map[$table];$value=$table==='trade_platforms'?$id:$old['name'];
        $q=$pdo->prepare("SELECT id FROM tenders WHERE `$field`=? LIMIT 1 FOR UPDATE");$q->execute([$value]);
        if($q->fetchColumn()){$pdo->rollBack();json_response(['success'=>false,'error'=>'Значение используется в тендере. Его можно отключить, но нельзя удалить или переименовать.'],409);}
    }
    if(in_array($action,['add','update'],true)){
        $q=$pdo->prepare("SELECT id FROM `$table` WHERE name=? AND id<>? LIMIT 1");$q->execute([$name,$id?:0]);
        if($q->fetchColumn()){$pdo->rollBack();json_response(['success'=>false,'error'=>'Такое название уже существует.'],409);}
    }
    if($action==='add'){
        $max=(int)$pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM `$table`")->fetchColumn();
        $pdo->prepare("INSERT INTO `$table` (name,sort_order,is_active) VALUES (?,?,1)")->execute([$name,min($max+1,1000000)]);
        $id=(int)$pdo->lastInsertId();
        if($hasTerminal)$pdo->prepare("UPDATE `$table` SET is_terminal=?,semantic_code=? WHERE id=?")->execute([(int)($terminal??0),'item_'.bin2hex(random_bytes(8)),$id]);
    }elseif($action==='update')$pdo->prepare("UPDATE `$table` SET name=?,sort_order=? WHERE id=?")->execute([$name,$order,$id]);
    elseif($action==='toggle')$pdo->prepare("UPDATE `$table` SET is_active=? WHERE id=?")->execute([(int)$active,$id]);
    else $pdo->prepare("DELETE FROM `$table` WHERE id=?")->execute([$id]);
    if($action==='update'&&$hasTerminal&&$terminal!==null)$pdo->prepare("UPDATE `$table` SET is_terminal=? WHERE id=?")->execute([(int)$terminal,$id]);
    $after=[];if($action!=='delete'){$q=$pdo->prepare("SELECT * FROM `$table` WHERE id=?");$q->execute([$id]);$after=$q->fetch(PDO::FETCH_ASSOC);}
    $before=$old?:[];unset($before['semantic_code'],$after['semantic_code']);
    $dictionaryTitle=['dict_tip_zakupki'=>'Тип закупки','dict_status_zayavki'=>'Статус заявки','dict_rezultat'=>'Результат тендера','dict_sposob_opredeleniya'=>'Способ определения победителя','trade_platforms'=>'Торговые площадки'][$table];
    audit_log($pdo,'settings',1,'dictionary_'.$action,['Справочник'=>$dictionaryTitle]+$before,['Справочник'=>$dictionaryTitle]+$after);
    $pdo->commit();
    json_response(['success'=>true,'id'=>$id,'message'=>'Изменения сохранены.']);
} catch(JsonException $e){
    json_response(['success'=>false,'error'=>'Некорректный JSON.'],400);
} catch(PDOException $e){
    if($pdo->inTransaction())$pdo->rollBack();
    error_log('TenderCRM dictionary operation failed.');
    json_response(['success'=>false,'error'=>'Операция не выполнена. Проверьте уникальность и связанные записи.'],$e->getCode()==='23000'?409:500);
} catch(Throwable $e){
    if($pdo->inTransaction())$pdo->rollBack();
    error_log('TenderCRM dictionary request failed.');
    json_response(['success'=>false,'error'=>'Некорректный запрос.'],400);
}
