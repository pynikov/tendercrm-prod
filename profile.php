<?php
$pageTitle='Мой профиль — TenderCRM';
require_once __DIR__.'/config.php';
require_once __DIR__.'/app/business_helpers.php';
$errors=[];
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
    $input=[];foreach(['current_password','password','password_confirm'] as $name){if(!isset($_POST[$name])||!is_string($_POST[$name]))$errors[$name]='Некорректное значение поля.';else $input[$name]=$_POST[$name];}
    if($errors)http_response_code(422);
    if(!$errors){try{$pdo->beginTransaction();business_change_own_password($pdo,(int)$_SESSION['user']['id'],$input['current_password'],$input['password'],$input['password_confirm']);$pdo->commit();destroy_login_session();header('Location: '.$baseUrl.'/',true,303);exit;}catch(BusinessValidationException $e){if($pdo->inTransaction())$pdo->rollBack();$errors=$e->fields;http_response_code(422);}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('Profile password change failed: '.get_class($e));$errors=['form'=>'Не удалось изменить пароль. Повторите попытку позже.'];http_response_code(500);}}
}
require_once __DIR__.'/header.php';
?>
<section class="profile-page"><h1>Мой профиль</h1><p>Учётная запись: <?= htmlspecialchars((string)($_SESSION['user']['username']??''),ENT_QUOTES,'UTF-8') ?></p><h2>Смена пароля</h2><p>Пароль должен содержать 12–72 байта. После изменения потребуется войти заново. Другие открытые сессии также завершатся.</p>
<?php if($errors): ?><div class="form-errors" role="alert" tabindex="-1"><ul><?php foreach($errors as $message): ?><li><?= htmlspecialchars($message,ENT_QUOTES,'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if(getenv('TENDERCRM_READ_ONLY_DEMO')==='1'): ?><p class="form-note">Демонстрационный режим: изменение пароля недоступно.</p><?php else: ?>
<form method="post" class="profile-password-form"><?= csrf_field() ?><div class="form-grid">
<div class="form-group"><label for="current-password">Текущий пароль</label><input type="password" id="current-password" name="current_password" autocomplete="current-password" required maxlength="1024"></div>
<div class="form-group"><label for="new-password">Новый пароль</label><input type="password" id="new-password" name="password" autocomplete="new-password" required maxlength="72"></div>
<div class="form-group"><label for="confirm-password">Повторите новый пароль</label><input type="password" id="confirm-password" name="password_confirm" autocomplete="new-password" required maxlength="72"></div>
</div><div class="form-actions"><button type="submit" class="ui-btn ui-btn--primary">Изменить пароль</button><a class="ui-btn ui-btn--secondary" href="<?= htmlspecialchars($baseUrl.'/index.php',ENT_QUOTES,'UTF-8') ?>">На главную</a></div></form><?php endif; ?></section>
<?php require_once __DIR__.'/footer.php'; ?>
