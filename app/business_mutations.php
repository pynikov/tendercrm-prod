<?php
/** Transactional business writes: optimistic concurrency, archival, retained documents. */
class BusinessConflictException extends BusinessValidationException {}
function business_expected_revision(array $input):int {
    $raw=$input['_revision']??null;
    if((!is_string($raw)&&!is_int($raw))||filter_var($raw,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])===false)throw new BusinessValidationException(['_revision'=>'Обновите форму: отсутствует корректная версия записи.']);
    return (int)$raw;
}
function business_assert_revision(array $record,array $input):void {
    if(business_expected_revision($input)!==(int)$record['revision'])throw new BusinessConflictException(['conflict'=>'Запись уже изменена другим сотрудником. Ваш ввод сохранен в форме. Сравните изменения перед повторным сохранением.']);
}
function business_mutation_access(string $section,string $action):void {
    // CLI maintenance is trusted; simulated/HTTP actors always use the same RBAC.
    if(PHP_SAPI!=='cli'||isset($_SESSION['user']))requireAction($section,$action);
}
function business_document_columns(string $section,?int $id=null):array {
    if($section==='tenders')return ['tekhnicheskaya_dokumentatsiya'=>['tekhnicheskaya_file','techdocs','del_tech'],'dokumenty_podachi'=>['podacha_file','zayavka','del_pod'],'protokoly_podvedeniya_itogov'=>['protokoly_file','protokoly','del_protokoly']];
    return in_array($section,['contracts','bank_guarantees','commercial_offers'],true)?['dokumenty'=>[$section==='contracts'&&$id?'new_files':'files','documents',$section==='contracts'?'delete_files':'delete_old']]:[];
}
function business_save(PDO $pdo,string $section,?int $id=null,?array $input=null,string $auditAction='update',?array $restoredDocuments=null):int {
    business_mutation_access($section,'write');
    if(!business_fields($section)||($id!==null&&$id<1))throw new BusinessValidationException(['id'=>'Некорректная запись.']);
    $input=$input??$_POST;business_validate_upload_request();$created=[];
    $pdo->beginTransaction();
    try{
        $old=[];
        if($id){$q=$pdo->prepare("SELECT * FROM `$section` WHERE id=? FOR UPDATE");$q->execute([$id]);$old=$q->fetch(PDO::FETCH_ASSOC);if(!$old)throw new BusinessConflictException(['conflict'=>'Запись больше не существует.']);business_assert_revision($old,$input);if(!empty($old['archived_at']))throw new BusinessConflictException(['conflict'=>'Запись в архиве. Сначала восстановите её.']);}
        $data=business_validate($pdo,$section,$input,$id,$old);
        if(!function_exists('business_before_save')||!function_exists('business_after_save'))throw new LogicException('Business workflow hooks are required');
        $data=business_before_save($pdo,$section,$id,$old,$data,$input);
        if($section==='tenders'&&$id)business_validate_tender_customer_change($pdo,$id,$old['customers_id'],$data['customers_id']);
        foreach(business_document_columns($section,$id) as $column=>[$field,$kind,$deleteField]){
            $existing=business_document_paths($old[$column]??'');$canonical=[];
            foreach($existing as $path){try{$normal=normalize_document_path($path);if(!str_starts_with($normal,$section.'/'))throw new InvalidArgumentException();$canonical[$normal]=$normal;}catch(InvalidArgumentException $e){$canonical[$path]=$path;}}
            if($restoredDocuments!==null){
                $keep=business_document_paths($restoredDocuments[$column]??'');
                foreach($keep as &$path){$path=normalize_document_path($path);$resolved=realpath(storage_path($path));$root=realpath(storage_path());if(!str_starts_with($path,$section.'/')||!$root||!$resolved||!str_starts_with($resolved,$root.DIRECTORY_SEPARATOR)||!is_file($resolved))throw new BusinessValidationException(['files'=>'Один из документов исторической версии недоступен.']);}unset($path);
                $new=[];
            }else{
                $delete=$input[$deleteField]??[];
                if(!is_array($delete))throw new BusinessValidationException([$deleteField=>'Некорректный список документов.']);
                $selected=[];
                foreach($delete as $path){
                    if(!is_string($path))throw new BusinessValidationException([$deleteField=>'Документ должен быть указан стабильным путем.']);
                    try{$path=normalize_document_path($path);}catch(InvalidArgumentException $e){throw new BusinessValidationException([$deleteField=>'Недопустимый документ.']);}
                    if(!isset($canonical[$path]))throw new BusinessValidationException([$deleteField=>'Документ не принадлежит текущей версии записи. Обновите форму.']);
                    $selected[$path]=true;
                }
                $keep=array_values(array_diff_key($canonical,$selected));
                $new=business_upload_files($field,$section,$kind);foreach($new as $path)$created[]=[$path,$section];
            }
            $paths=array_values(array_unique(array_merge($keep,$new)));
            $data[$column]=$section==='tenders'?implode('|',$paths):json_encode($paths,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
            if(strlen($data[$column])>60000)throw new BusinessValidationException([$field=>'Слишком много файлов: сократите количество или длину имен.']);
        }
        $actor=isset($_SESSION['user']['id'])?(int)$_SESSION['user']['id']:null;
        $data['revision']=$id?(int)$old['revision']+1:1;$data['updated_by']=$actor;if(!$id)$data['created_by']=$actor;
        $fields=array_keys($data);
        if($id){$sql="UPDATE `$section` SET ".implode(',',array_map(fn($f)=>"`$f`=?",$fields)).' WHERE id=? AND revision=?';$values=array_merge(array_values($data),[$id,(int)$old['revision']]);}
        else{$sql="INSERT INTO `$section` (`".implode('`,`',$fields).'`) VALUES ('.implode(',',array_fill(0,count($fields),'?')).')';$values=array_values($data);}
        $q=$pdo->prepare($sql);$q->execute($values);if($id&&$q->rowCount()!==1)throw new BusinessConflictException(['conflict'=>'Версия записи изменилась. Обновите форму.']);$saved=$id??(int)$pdo->lastInsertId();
        business_after_save($pdo,$section,$saved,$old,$data,$input);
        $q=$pdo->prepare("SELECT * FROM `$section` WHERE id=?");$q->execute([$saved]);$after=$q->fetch(PDO::FETCH_ASSOC);
        if(!$after)throw new RuntimeException('Saved business record unavailable');
        $action=!$id?'create':($auditAction==='restore_version'?'restore_version':($section==='responsible_persons'&&(int)$old['customer_id']!==(int)$after['customer_id']?'transfer':'update'));
        audit_log($pdo,$section,$saved,$action,$old,$after);
        $pdo->commit();return $saved;
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();foreach($created as [$path,$owner])business_delete_document($path,$owner);throw $e;}
}
function business_process_form(PDO $pdo,string $section,?int $id=null):array {
    if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST')return [];
    try{business_save($pdo,$section,$id);$_SESSION['success']='Изменения сохранены.';header('Location: '.business_return_url($section),true,303);exit;}
    catch(BusinessConflictException $e){http_response_code(409);return $e->fields;}
    catch(BusinessValidationException $e){http_response_code(422);return $e->fields;}
    catch(InvalidArgumentException $e){http_response_code(422);return ['files'=>$e->getMessage()];}
    catch(PDOException $e){error_log('Business write failed in '.$section.' SQLSTATE '.$e->getCode());http_response_code(409);return ['form'=>'Не удалось сохранить запись. Проверьте уникальность и связанные данные.'];}
    catch(Throwable $e){error_log('Business write failed in '.$section.': '.get_class($e).' at '.basename($e->getFile()).':'.$e->getLine());http_response_code(500);return ['form'=>'Не удалось сохранить запись. Попробуйте позже.'];}
}
function business_archive(PDO $pdo,string $section,int $id,array $input,bool $restore=false):void {
    business_mutation_access($section,'delete');
    if(!business_fields($section)||$id<1)throw new BusinessValidationException(['id'=>'Некорректная запись.']);
    $pdo->beginTransaction();
    try{
        $q=$pdo->prepare("SELECT * FROM `$section` WHERE id=? FOR UPDATE");$q->execute([$id]);$old=$q->fetch(PDO::FETCH_ASSOC);
        if(!$old)throw new BusinessConflictException(['conflict'=>'Запись не найдена.']);business_assert_revision($old,$input);
        if($restore===empty($old['archived_at']))throw new BusinessConflictException(['conflict'=>$restore?'Запись уже восстановлена.':'Запись уже находится в архиве.']);
        if($section==='executors'&&!$restore){
            $q=$pdo->prepare('SELECT * FROM users WHERE executor_id=? FOR UPDATE');$q->execute([$id]);$user=$q->fetch(PDO::FETCH_ASSOC);
            if($user){
                if(isset($_SESSION['user'])&&($_SESSION['user']['role']??'')!=='Администратор')throw new BusinessValidationException(['account'=>'Архивировать сотрудника со связанной учетной записью может только администратор.']);
                protect_last_administrator($pdo,(int)$user['id'],false);
                $pdo->prepare('UPDATE users SET is_active=0,revision=revision+1 WHERE id=?')->execute([$user['id']]);$updated=$user;$updated['is_active']=0;$updated['revision']=(int)$user['revision']+1;audit_log($pdo,'users',(int)$user['id'],'employee_archive',$user,$updated);
            }
        }
        $actor=isset($_SESSION['user']['id'])?(int)$_SESSION['user']['id']:null;
        $q=$pdo->prepare("UPDATE `$section` SET archived_at=".($restore?'NULL':'UTC_TIMESTAMP()').",archived_by=?,updated_by=?,revision=revision+1 WHERE id=? AND revision=?");$q->execute([$restore?null:$actor,$actor,$id,(int)$old['revision']]);if($q->rowCount()!==1)throw new BusinessConflictException(['conflict'=>'Версия записи изменилась.']);
        $q=$pdo->prepare("SELECT * FROM `$section` WHERE id=?");$q->execute([$id]);$after=$q->fetch(PDO::FETCH_ASSOC);audit_log($pdo,$section,$id,$restore?'restore':'archive',$old,$after);$pdo->commit();
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
}
function business_delete(PDO $pdo,string $section,int $id):void {
    try{business_archive($pdo,$section,$id,$_POST);$_SESSION['success']='Запись перемещена в архив. Документы и история сохранены.';header('Location: '.business_return_url($section),true,303);exit;}
    catch(BusinessConflictException $e){app_error_page(409,implode(' ',array_values($e->fields)));}
    catch(BusinessValidationException $e){app_error_page(422,implode(' ',array_values($e->fields)));}
    catch(Throwable $e){error_log('Business archive failed in '.$section);app_error_page(409,'Не удалось переместить запись в архив. Проверьте связанные учетные записи и повторите запрос.');}
}
function business_restore_version(PDO $pdo,string $section,int $id,int $eventId,string $side,array $input):int {
    business_mutation_access($section,'write');
    if(!business_fields($section)||!in_array($side,['before','after'],true)||$eventId<1)throw new BusinessValidationException(['version'=>'Некорректная историческая версия.']);
    $q=$pdo->prepare('SELECT before_data,after_data FROM audit_events WHERE id=? AND section=? AND record_id=?');$q->execute([$eventId,$section,$id]);$event=$q->fetch(PDO::FETCH_ASSOC);
    $snapshot=$event?json_decode((string)$event[$side.'_data'],true):null;if(!is_array($snapshot)||!$snapshot)throw new BusinessValidationException(['version'=>'Историческая версия не найдена.']);
    $restore=array_intersect_key($snapshot,array_flip(business_fields($section)));$restore['record_state']=$snapshot['record_state']??'active';$restore['_revision']=$input['_revision']??null;
    return business_save($pdo,$section,$id,$restore,'restore_version',$snapshot);
}
