<?php
declare(strict_types=1);
require_once __DIR__.'/audit.php';
require_once __DIR__.'/view_helpers.php';
class AccountRequestException extends RuntimeException {
    public function __construct(public int $status,public array $fields){parent::__construct((string)reset($fields));}
}
function account_invalid_result(array $errors,int $status=422):array {http_response_code($status);return ['errors'=>$errors,'status'=>$status];}
function account_sections():array {return ['tenders'=>'Тендеры','customers'=>'Заказчики и ответственные','executors'=>'Сотрудники','contracts'=>'Договоры','bank_guarantees'=>'Гарантии','commercial_offers'=>'Предложения'];}
function account_positive_id($value):?int {
    if(!is_string($value)&&!is_int($value))return null;
    $id=filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);return $id===false?null:$id;
}
function account_expected_revision(array $input):int {
    $revision=account_positive_id($input['_revision']??null);
    if($revision===null)throw new AccountRequestException(422,['_revision'=>'Обновите форму: отсутствует корректная версия учётной записи.']);return $revision;
}
function account_input(#[\SensitiveParameter] array $input):array {
    $errors=[];$data=[];
    foreach(['username','role','password','password_confirm','executor_id','is_read_only','_revision'] as $field)if(isset($input[$field])&&!is_string($input[$field])&&!is_int($input[$field]))$errors[$field]='Некорректное значение поля.';
    if($errors)return [[], $errors];
    $data['username']=trim((string)($input['username']??''));$data['role']=(string)($input['role']??'Пользователь');
    $readonly=$input['is_read_only']??'0';if(!in_array($readonly,[0,1,'0','1'],true))$errors['is_read_only']='Некорректный режим доступа.';$data['is_read_only']=(string)$readonly==='1'?1:0;
    if(!preg_match('/^[A-Za-z0-9_.@-]{3,50}$/D',$data['username']))$errors['username']='Логин: 3–50 латинских букв, цифр или символов _.@-.';
    if(!in_array($data['role'],['Администратор','Руководитель','Пользователь'],true))$errors['role']='Выберите корректную роль.';
    foreach(account_sections() as $section=>$label){
        foreach(['read'=>'access_'.$section,'write'=>'access_'.$section.'_write','delete'=>'access_'.$section.'_delete'] as $action=>$key){$v=$input[$key]??'0';if(!in_array($v,[0,1,'0','1'],true)){$errors[$key]='Некорректное право доступа.';$v='0';}$data[$key]=$data['role']==='Пользователь'&&(string)$v==='1'?1:0;}
        if(!$data['access_'.$section]){$data['access_'.$section.'_write']=0;$data['access_'.$section.'_delete']=0;}
    }
    return [$data,$errors];
}
function account_pdo_status(PDOException $error):int {
    return in_array((string)$error->getCode(),['23000','40001','40P01'],true)||(int)($error->errorInfo[1]??0)===1205?409:500;
}
function account_write_access():void {if(function_exists('requireAction')&&(PHP_SAPI!=='cli'||isset($_SESSION['user'])))requireAction('settings','write');}
function account_save(PDO $pdo,#[\SensitiveParameter] array $input,?int $id=null):array {
    account_write_access();
    try{
        if($id!==null&&$id<1)throw new AccountRequestException(400,['id'=>'Некорректный ID пользователя.']);
        $pdo->beginTransaction();
        // All account mutations lock administrators before their target row.
        protect_last_administrator($pdo,0,true);$old=[];
        if($id){$q=$pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE');$q->execute([$id]);$old=$q->fetch(PDO::FETCH_ASSOC);if(!$old)throw new AccountRequestException(404,['id'=>'Пользователь не найден.']);$revision=account_expected_revision($input);if((int)$old['revision']!==$revision)throw new AccountRequestException(409,['_revision'=>'Учётная запись уже изменена. Ваш ввод сохранён; откройте актуальную форму.']);}
        [$data,$errors]=account_input($input);if($errors)throw new AccountRequestException(422,$errors);
        $password=(string)($input['password']??'');$confirm=(string)($input['password_confirm']??'');
        if((!$id||$password!=='')&&(strlen($password)<12||strlen($password)>72||str_contains($password,"\0")))$errors['password']='Пароль: от 12 до 72 байт, без нулевых байтов.';
        if($password!==$confirm)$errors['password_confirm']='Пароли не совпадают.';
        $executor=$id?($old['executor_id']===null?null:(int)$old['executor_id']):null;
        if(array_key_exists('executor_id',$input)){if($input['executor_id']==='')$executor=null;else{$executor=account_positive_id($input['executor_id']);if($executor===null)$errors['executor_id']='Выберите существующего сотрудника.';}}
        if($errors)throw new AccountRequestException(422,$errors);
        $data['is_active']=$id?(int)$old['is_active']:1;
        protect_last_administrator($pdo,$id??0,$data['role']==='Администратор'&&$data['is_active']===1&&!$data['is_read_only']);
        $q=$pdo->prepare('SELECT id FROM users WHERE username=? AND id<>? LIMIT 1');$q->execute([$data['username'],$id??0]);if($q->fetchColumn())throw new AccountRequestException(422,['username'=>'Такой логин уже используется.']);
        if($executor!==null){$historical=$id&&!$data['is_active']&&(int)($old['executor_id']??0)===$executor;
            $q=$pdo->prepare('SELECT id FROM executors WHERE id=?'.($historical?'':" AND status='Работает' AND archived_at IS NULL AND record_state='active'").' FOR UPDATE');$q->execute([$executor]);if(!$q->fetchColumn())throw new AccountRequestException(422,['executor_id'=>'Выберите работающего сотрудника вне архива.']);
            $q=$pdo->prepare('SELECT id FROM users WHERE executor_id=? AND id<>? LIMIT 1 FOR UPDATE');$q->execute([$executor,$id??0]);if($q->fetchColumn())throw new AccountRequestException(422,['executor_id'=>'Сотрудник уже связан с другой учётной записью.']);
        }
        $data['executor_id']=$executor;if($password!=='')$data['password']=app_password_hash($password);
        $fields=array_keys($data);$values=array_values($data);
        if($id){$q=$pdo->prepare('UPDATE users SET '.implode(',',array_map(static fn($f)=>"`$f`=?",$fields)).',revision=revision+1 WHERE id=? AND revision=?');$q->execute([...$values,$id,(int)$old['revision']]);if($q->rowCount()!==1)throw new AccountRequestException(409,['_revision'=>'Конфликт сохранения учётной записи.']);}
        else{$q=$pdo->prepare('INSERT INTO users (`'.implode('`,`',$fields).'`) VALUES ('.implode(',',array_fill(0,count($fields),'?')).')');$q->execute($values);$id=(int)$pdo->lastInsertId();}
        $q=$pdo->prepare('SELECT * FROM users WHERE id=?');$q->execute([$id]);$after=$q->fetch(PDO::FETCH_ASSOC);audit_log($pdo,'users',$id,$old?($password!==''?'password_change':'update'):'create',$old,$after);$pdo->commit();
        return ['id'=>$id,'password_changed'=>$password!=='','self_changed'=>(int)($_SESSION['user']['id']??0)===$id];
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof AccountRequestException)return account_invalid_result($e->fields,$e->status);if($e instanceof PDOException){error_log('Account write failed SQLSTATE '.$e->getCode());return account_invalid_result(['form'=>'Не удалось сохранить учётную запись. Проверьте уникальность и связи.'],account_pdo_status($e));}if($e instanceof RuntimeException)return account_invalid_result(['form'=>$e->getMessage()],422);error_log('Account write failed: '.get_class($e));return account_invalid_result(['form'=>'Не удалось сохранить учётную запись.'],500);}
}
function account_change_access(PDO $pdo,int $id,array $input,string $action):array {
    account_write_access();
    if($id<1)return account_invalid_result(['id'=>'Некорректный ID пользователя.'],400);
    if(!in_array($action,['toggle','delete'],true))return account_invalid_result(['action'=>'Некорректная операция.'],400);
    try{
        $pdo->beginTransaction();protect_last_administrator($pdo,0,true);
        $q=$pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE');$q->execute([$id]);$old=$q->fetch(PDO::FETCH_ASSOC);if(!$old)throw new AccountRequestException(404,['id'=>'Пользователь не найден.']);
        $revision=account_expected_revision($input);if((int)$old['revision']!==$revision)throw new AccountRequestException(409,['_revision'=>'Учётная запись уже изменена. Обновите список.']);
        if($id===(int)($_SESSION['user']['id']??0))throw new AccountRequestException(422,['id'=>'Нельзя удалить или переключить собственный доступ. Используйте редактирование профиля доступа.']);
        if($action==='delete'){protect_last_administrator($pdo,$id,false);audit_log($pdo,'users',$id,'delete',$old,[]);$q=$pdo->prepare('DELETE FROM users WHERE id=? AND revision=?');$q->execute([$id,$revision]);}
        else{$active=(int)!$old['is_active'];protect_last_administrator($pdo,$id,$active===1&&$old['role']==='Администратор'&&!$old['is_read_only']);
            if($active&&!empty($old['executor_id'])){$q=$pdo->prepare("SELECT id FROM executors WHERE id=? AND status='Работает' AND archived_at IS NULL AND record_state='active' FOR UPDATE");$q->execute([$old['executor_id']]);if(!$q->fetchColumn())throw new AccountRequestException(422,['executor_id'=>'Сначала активируйте связанный профиль сотрудника.']);}
            $q=$pdo->prepare('UPDATE users SET is_active=?,revision=revision+1 WHERE id=? AND revision=?');$q->execute([$active,$id,$revision]);$after=array_replace($old,['is_active'=>$active,'revision'=>$revision+1]);audit_log($pdo,'users',$id,$active?'activate':'deactivate',$old,$after);
        }
        if($q->rowCount()!==1)throw new AccountRequestException(409,['_revision'=>'Конфликт изменения учётной записи.']);$pdo->commit();return ['id'=>$id];
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof AccountRequestException)return account_invalid_result($e->fields,$e->status);if($e instanceof PDOException){error_log('Account mutation failed SQLSTATE '.$e->getCode());return account_invalid_result(['form'=>'Не удалось изменить доступ. Проверьте связанные данные.'],account_pdo_status($e));}return account_invalid_result(['form'=>$e instanceof RuntimeException?$e->getMessage():'Не удалось изменить доступ.'],$e instanceof RuntimeException?422:500);}
}
function account_action_error(array $errors,int $status):never {
    global $pdo,$baseUrl;http_response_code($status);require dirname(__DIR__).'/header.php';echo '<section class="form-errors" role="alert"><h1>Операция не выполнена</h1><ul>';foreach($errors as $error)echo '<li>'.htmlspecialchars((string)$error,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'</li>';echo '</ul><a class="ui-btn" href="'.htmlspecialchars($baseUrl.'/settings.php?tab=users',ENT_QUOTES,'UTF-8').'">Вернуться к пользователям</a></section>';require dirname(__DIR__).'/footer.php';exit;
}
function account_form_record(array $old,#[\SensitiveParameter] array $input):array {
    $record=$old;unset($record['password'],$record['password_confirm']);
    foreach(['username','role','executor_id'] as $field)if(array_key_exists($field,$input)&&is_scalar($input[$field]))$record[$field]=$input[$field];
    $checkboxes=['is_read_only'];foreach(account_sections() as $section=>$label)$checkboxes=array_merge($checkboxes,['access_'.$section,'access_'.$section.'_write','access_'.$section.'_delete']);
    foreach($checkboxes as $field)$record[$field]=isset($input[$field])&&in_array($input[$field],[1,'1'],true)?1:0;
    $record['_revision']=is_string($input['_revision']??null)||is_int($input['_revision']??null)?(string)$input['_revision']:'';
    return $record;
}
function account_form(#[\SensitiveParameter] array $record,array $errors=[],bool $new=false,array $employees=[]):void {
    global $baseUrl;
    $value=static fn($key)=>htmlspecialchars((string)($record[$key]??''),ENT_QUOTES,'UTF-8');
    ?>
    <div class="user-form-page"><h1><?= $new?'Добавить пользователя':'Редактировать пользователя' ?></h1>
    <?php if(!empty($_SESSION['info'])): ?><p class="form-note" role="status"><?= htmlspecialchars($_SESSION['info']) ?></p><?php unset($_SESSION['info']); endif; ?>
    <?php if($errors): ?><div class="error-message" role="alert"><ul><?php foreach($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul><?php if(!$new&&http_response_code()===409): ?><a href="<?= htmlspecialchars($baseUrl) ?>/users/edit.php?id=<?= (int)($record['id']??0) ?>">Открыть актуальную форму</a><?php endif; ?></div><?php endif; ?>
    <div class="user-form-container form-container"><form method="post" data-business-form><fieldset<?= hasAction('settings','write')?'':' disabled' ?> style="min-width:0;border:0;padding:0;margin:0">
        <?= csrf_field() ?><?php if(!$new): ?><input type="hidden" name="_revision" value="<?= htmlspecialchars((string)($record['_revision']??$record['revision']??''),ENT_QUOTES,'UTF-8') ?>"><?php endif; ?>
        <div class="form-grid">
            <div class="form-row"><label class="form-label" for="username">Логин *</label><div class="form-field"><input id="username" name="username" required minlength="3" maxlength="50" autocomplete="username" value="<?= $value('username') ?>"></div></div>
            <div class="form-row"><label class="form-label" for="role">Роль *</label><div class="form-field"><select id="role" name="role"><?php foreach(['Пользователь','Руководитель','Администратор'] as $role): ?><option<?=($record['role']??'Пользователь')===$role?' selected':''?>><?= $role ?></option><?php endforeach; ?></select></div></div>
            <div class="form-row"><label class="form-label" for="executor_id">Сотрудник</label><div class="form-field"><select id="executor_id" name="executor_id"><option value="">Без привязки</option><?php foreach($employees as $employee): ?><option value="<?= (int)$employee['id'] ?>"<?= (int)($record['executor_id']??0)===(int)$employee['id']?' selected':'' ?>><?= htmlspecialchars($employee['fio_ispolnitelya']) ?></option><?php endforeach; ?></select><p class="form-note">Профиль сотрудника и право входа управляются отдельно.</p></div></div>
            <div class="form-row"><label class="form-label" for="is_read_only">Режим доступа</label><div class="form-field"><label><input type="checkbox" id="is_read_only" name="is_read_only" value="1"<?= !empty($record['is_read_only'])?' checked':'' ?>> Только чтение</label><p class="form-note">Запрещает изменения во всех разделах. Смена собственного пароля доступна.</p></div></div>
            <div class="form-row"><label class="form-label" for="password"><?= $new?'Пароль *':'Новый пароль' ?></label><div class="form-field"><input type="password" id="password" name="password" autocomplete="new-password" maxlength="72"<?= $new?' required':'' ?>><p class="form-note"><?= $new?'От 12 до 72 байт.':'Оставьте пустым, чтобы сохранить пароль.' ?></p></div></div>
            <div class="form-row"><label class="form-label" for="password_confirm">Повтор пароля<?= $new?' *':'' ?></label><div class="form-field"><input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" maxlength="72"<?= $new?' required':'' ?>></div></div>
        </div>
        <fieldset class="permissions-section"><legend>Права для роли «Пользователь»</legend><p class="form-note">Изменение и архивирование требуют права чтения. Руководителю доступны бизнес-разделы; настройки — администратору.</p>
        <table class="crm-table crm-table--cards account-permissions"><thead><tr><th scope="col">Раздел</th><th scope="col">Чтение</th><th scope="col">Создание и изменение</th><th scope="col">Архивирование и восстановление</th></tr></thead><tbody>
        <?php foreach(account_sections() as $section=>$label): ?><tr class="registry-row"><th scope="row" data-label="Раздел"><?= $label ?></th><?php foreach(['read'=>'access_'.$section,'write'=>'access_'.$section.'_write','delete'=>'access_'.$section.'_delete'] as $action=>$key): ?><td data-label="<?= ['read'=>'Чтение','write'=>'Изменение','delete'=>'Архивирование'][$action] ?>"><label class="permission-option"><input type="checkbox" name="<?= $key ?>" value="1" aria-label="<?= htmlspecialchars($label.' — '.['read'=>'чтение','write'=>'изменение','delete'=>'архивирование'][$action]) ?>"<?= !empty($record[$key])?' checked':'' ?>></label></td><?php endforeach; ?></tr><?php endforeach; ?>
        </tbody></table></fieldset>
        <div class="form-actions"><button type="submit" class="ui-btn ui-btn--primary">Сохранить</button><a class="ui-btn ui-btn--secondary" href="<?= htmlspecialchars($baseUrl) ?>/settings.php?tab=users">Отмена</a></div>
    </fieldset></form></div></div><script src="<?= htmlspecialchars($baseUrl) ?>/assets/business-forms.js?v=<?= ui_asset_version(__DIR__.'/../assets/business-forms.js') ?>" defer></script>
    <?php
}
