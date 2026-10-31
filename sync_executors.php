<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';requireAccess('settings');
$_SESSION['info']='Доступ сотруднику выдаётся отдельно: выберите профиль в форме добавления пользователя.';
header('Location: '.$baseUrl.'/users/add.php',true,303);exit;
