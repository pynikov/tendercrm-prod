<?php
/** Transactional, secret-redacted business history. */
function audit_sections():array {return ['tenders','customers','executors','responsible_persons','contracts','bank_guarantees','commercial_offers','users','settings'];}
function audit_field_label(string $field):string {
    $labels=['id'=>'Номер записи','username'=>'Логин','role'=>'Роль','is_active'=>'Доступ активен','is_read_only'=>'Только просмотр','executor_id'=>'Сотрудник','key'=>'Параметр','value'=>'Значение','company_name'=>'Название организации','active_theme'=>'Тема оформления'];
    if(isset($labels[$field]))return $labels[$field];
    if(preg_match('/^access_(tenders|customers|executors|contracts|bank_guarantees|commercial_offers)(?:_(write|delete))?$/D',$field,$m))return (['tenders'=>'Тендеры','customers'=>'Заказчики','executors'=>'Сотрудники','contracts'=>'Договоры','bank_guarantees'=>'Гарантии','commercial_offers'=>'Предложения'][$m[1]]).' — '.(['write'=>'изменение','delete'=>'архивирование'][$m[2]??'']??'просмотр');
    if(function_exists('business_field_label')){$label=business_field_label($field);if($label!==$field)return $label;}
    return ['revision'=>'Версия','created_at'=>'Создано','updated_at'=>'Изменено'][$field]??'Поле записи';
}
function audit_safe_data(array $data):array {
    $safe=[];
    foreach($data as $key=>$value){
        if(!is_string($key)||preg_match('/password|parol|csrf|token|secret|credential|auth/i',$key))continue;
        if(is_array($value))$value=audit_safe_data($value);
        elseif(!is_scalar($value)&&$value!==null)continue;
        $safe[$key]=$value;
    }
    return $safe;
}
function audit_log(PDO $pdo,string $section,int $recordId,string $action,array $before=[],array $after=[]):int {
    if(!$pdo->inTransaction())throw new LogicException('Audit requires the mutation transaction');
    if(!in_array($section,audit_sections(),true)||$recordId<1||!preg_match('/^[a-z][a-z0-9_]{0,39}$/D',$action))throw new InvalidArgumentException('Недопустимое событие истории');
    $before=audit_safe_data($before);$after=audit_safe_data($after);$changes=[];
    foreach(array_unique(array_merge(array_keys($before),array_keys($after))) as $key){
        if(($before[$key]??null)!==($after[$key]??null))$changes[$key]=['before'=>$before[$key]??null,'after'=>$after[$key]??null];
    }
    $encode=static fn(array $data)=>json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
    $user=$_SESSION['user']??[];$actor=isset($user['id'])?(int)$user['id']:null;
    $name=mb_substr((string)($user['username']??$user['login']??'System'),0,100);
    $revision=max(0,(int)($after['revision']??$before['revision']??0));
    $stmt=$pdo->prepare('INSERT INTO audit_events (actor_user_id,actor_name,section,record_id,action,revision,changes,before_data,after_data,created_at) VALUES (?,?,?,?,?,?,?,?,?,UTC_TIMESTAMP())');
    $stmt->execute([$actor,$name,$section,$recordId,$action,$revision,$encode($changes),$before?$encode($before):null,$after?$encode($after):null]);
    return (int)$pdo->lastInsertId();
}
function audit_snapshot_paths(string $section,array $snapshot):array {
    $columns=['tenders'=>['tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'],'contracts'=>['dokumenty'],'bank_guarantees'=>['dokumenty'],'commercial_offers'=>['dokumenty']][$section]??[];
    $paths=[];
    foreach($columns as $column){
        $raw=$snapshot[$column]??'';$values=is_array($raw)?$raw:json_decode((string)$raw,true);
        if(!is_array($values))$values=preg_split('/[,|]/',(string)$raw);
        foreach($values as $path){if(!is_string($path))continue;try{$path=normalize_document_path(trim($path));if(str_starts_with($path,$section.'/'))$paths[$path]=true;}catch(InvalidArgumentException $e){}}
    }
    return $paths;
}
function audit_document_references(PDO $pdo,bool $lock=false):array {
    $references=[];
    $stmt=$pdo->query("SELECT section,before_data,after_data FROM audit_events WHERE section IN ('tenders','contracts','bank_guarantees','commercial_offers')".($lock?' FOR UPDATE':''));
    while($event=$stmt->fetch(PDO::FETCH_ASSOC))foreach(['before_data','after_data'] as $column){
        $snapshot=json_decode((string)($event[$column]??''),true);
        if(is_array($snapshot))$references+=audit_snapshot_paths($event['section'],$snapshot);
    }
    return $references;
}
function historical_document_url(string $section,int $recordId,int $eventId,string $path):string {
    return rtrim((string)($GLOBALS['baseUrl']??''),'/').'/download.php?'.http_build_query(['file'=>normalize_document_path($path),'event'=>$eventId,'record'=>$recordId]);
}
