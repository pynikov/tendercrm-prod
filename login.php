<?php
/**
 * login.php — страница авторизации с защитой
 * Защита от взлома:
 *  - Rate limiting (ограничение попыток)
 *  - CSRF токен
 *  - Хеширование паролей
 *  - Session security
 *  - Логирование попыток
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/theme_config.php';

// Если уже залогинены, отправим на главную
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Every account uses the users table and a password hash. Legacy plaintext login is disabled.
$error = null;
$is_blocked = false;
$block_time_remaining = 900;
csrf_token();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['login'] ?? null) || !is_string($_POST['password'] ?? null) || strlen($_POST['login']) > 100 || strlen($_POST['password']) > 1024) app_abort(422, 'Некорректные данные входа');
    $login = trim((string)($_POST['login'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    try {
        $is_blocked = login_rate_limit($login);
        if ($is_blocked) {
            http_response_code(429);
            header('Retry-After: 900');
            $error = 'Слишком много попыток входа. Повторите через 15 минут.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
            $stmt->execute([$login]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            // A fixed dummy hash keeps timing similar for unknown accounts.
            $hash = $user['password'] ?? login_dummy_hash();
            $valid = !str_contains($password,"\0") && password_verify($password, $hash);
            if ($user && $valid && (int)$user['is_active'] === 1) {
                $pdo->beginTransaction();
                $locked = $pdo->prepare('SELECT * FROM users WHERE id = ? FOR UPDATE');
                $locked->execute([$user['id']]);
                $user = $locked->fetch(PDO::FETCH_ASSOC);
                if (!$user || !(int)$user['is_active'] || strcasecmp((string)$user['username'],$login)!==0 || !password_verify($password, $user['password'])) throw new AuthenticationRejected();
                $hash = $user['password'];
                if (!empty($user['executor_id'])) {
                    $employee = $pdo->prepare("SELECT id FROM executors WHERE id = ? AND status = 'Работает' AND archived_at IS NULL AND record_state='active' FOR UPDATE");
                    $employee->execute([$user['executor_id']]);
                    if (!$employee->fetchColumn()) throw new AuthenticationRejected();
                }
                login_rate_limit($login, false, true);
                if (app_password_needs_rehash($hash)) {
                    $hash = app_password_hash($password);
                    $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$hash, $user['id']]);
                }
                $pdo->commit();
                session_regenerate_id(true);
                $_SESSION = ['user' => ['id' => (int)$user['id']], 'password_version' => hash('sha256', $hash), 'authenticated_at' => time(), 'last_activity' => time(), 'csrf_token' => bin2hex(random_bytes(32))];
                header('Location: ' . $baseUrl . '/index.php', true, 303);
                exit;
            }
            login_rate_limit($login, true);
            $error = 'Неверный логин или пароль.';
        }
    } catch (AuthenticationRejected $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        try {
            $is_blocked=login_rate_limit($login,true);
            if($is_blocked){http_response_code(429);header('Retry-After: 900');}
            else http_response_code(200);
            $error=$is_blocked?'Слишком много попыток входа. Повторите через 15 минут.':'Неверный логин или пароль.';
        } catch(Throwable $counterError) {
            error_log('TenderCRM login limiter unavailable.');http_response_code(503);$error='Вход временно недоступен. Повторите позже.';
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('TenderCRM login processing failed.');
        http_response_code(503);
        $error = 'Вход временно недоступен. Повторите позже.';
    }
}

// Metadata of the canonical public entry page; private application pages remain noindex.
$pageTitle = 'TenderCRM — управление тендерами, договорами и гарантиями';
$metaDescription = 'TenderCRM — система управления тендерами, заказчиками, договорами и банковскими гарантиями. Контролируйте сроки, документы и работу команды в одном интерфейсе.';
$metaKeywords = '';
$entryCanonical = rtrim($baseUrl, '/') . '/';
$publicEntry = in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
    && parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) === '/';
header('X-Robots-Tag: '.($publicEntry ? 'index, follow' : 'noindex, nofollow, noarchive'));

?>

<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title><?= htmlspecialchars($pageTitle) ?></title><meta name="description" content="<?= htmlspecialchars($metaDescription) ?>"><meta name="robots" content="<?= $publicEntry ? 'index, follow' : 'noindex, nofollow, noarchive' ?>"><link rel="canonical" href="<?= htmlspecialchars($entryCanonical) ?>"><meta property="og:type" content="website"><meta property="og:site_name" content="TenderCRM"><meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>"><meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>"><meta property="og:url" content="<?= htmlspecialchars($entryCanonical) ?>"><meta name="twitter:card" content="summary"><link rel="icon" href="<?= htmlspecialchars($baseUrl) ?>/favicon.php"><style data-crm-entry-style="1">
*{box-sizing:border-box}html{color-scheme:light}body.crm-entry{margin:0;min-height:100vh;min-height:100svh;display:grid;align-items:center;padding:36px 24px;background:radial-gradient(ellipse at 12% 8%,#dceafc 0,transparent 42%),radial-gradient(ellipse at 90% 92%,#dff1ed 0,transparent 40%),#f3f6fb;color:#172c46;font:15px/1.6 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}button,input,select{font:inherit}a{color:#166c8b;text-underline-offset:3px}.entry-shell{width:100%;max-width:1040px;margin:auto}.entry-card{display:grid;grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr);overflow:hidden;border:1px solid #d9e3ef;border-radius:24px;background:#fff;box-shadow:0 22px 65px #203b6414}.entry-intro{padding:38px 36px;background:linear-gradient(145deg,#f4f8ff,#edf7f6);border-right:1px solid #dfe7f0}.entry-brand{display:flex;align-items:center;gap:15px;margin-bottom:25px}.entry-logo{width:76px;height:76px;flex:0 0 76px;display:grid;place-items:center}.entry-logo img,.entry-logo svg{display:block;width:76px;height:76px;object-fit:contain}.entry-version{display:inline-block;padding:3px 9px;border:1px solid #cddfed;border-radius:20px;background:#ffffffb3;font-size:12px;color:#566d85}.entry-kicker{margin:0;color:#52708a;font-size:12px;letter-spacing:.08em;text-transform:uppercase}.entry-intro h1{margin:7px 0 9px;font-size:34px;line-height:1.2;letter-spacing:-.035em;overflow-wrap:anywhere}.entry-tagline{margin:0;font-size:21px;line-height:1.35;font-weight:650}.entry-description{margin:14px 0 27px;color:#526b83;font-size:15px;line-height:1.75}.entry-features{list-style:none;padding:0;margin:0;display:grid;gap:19px}.entry-feature{display:flex;gap:13px;align-items:flex-start}.entry-feature-icon{display:grid;place-items:center;width:34px;height:34px;flex:0 0 34px;background:#fff;border:1px solid #d6e2ed;border-radius:10px;color:#147b80;font-size:15px;font-weight:750}.entry-feature strong{display:block;font-size:15px;color:#243f59}.entry-feature p{margin:3px 0 0;color:#597087;font-size:13px;line-height:1.65}.entry-company{margin:26px 0 0;padding-top:18px;border-top:1px solid #d5e3ec;color:#5c7287;font-size:12px}.entry-panel{padding:38px 36px;min-height:650px;display:flex;flex-direction:column;min-width:0}.entry-panel h2{margin:0 0 7px;font-size:25px;line-height:1.3;letter-spacing:-.02em}.entry-lead{margin:0 0 18px;color:#60758a;font-size:14px}.entry-notice{padding:12px 14px;background:#edf8f3;border:1px solid #cce7dc;border-radius:10px;color:#25644c;font-size:12px;line-height:1.6;margin-bottom:20px}.entry-notice strong{display:block;font-size:13px}.demo-accounts h2{font-size:18px;margin:0 0 5px}.demo-accounts>p{margin:0 0 15px;font-size:13px;color:#60758a}.entry-role-grid,.demo-account-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.entry-role-grid--three{grid-template-columns:1fr}.entry-role-grid form,.demo-account-form{margin:0;min-width:0}.entry-role-button,.demo-account-button{display:flex;align-items:flex-start;justify-content:center;flex-direction:column;gap:2px;width:100%;height:100%;min-height:70px;padding:11px 14px;background:#f8fbff;border:1px solid #d4e1ef;border-radius:10px;color:#253f5b;text-align:left;cursor:pointer;transition:background .16s,border-color .16s,transform .16s,box-shadow .16s}.entry-role-button strong,.demo-account-button strong{font-size:14px;font-weight:650;line-height:1.4}.entry-role-button span,.demo-account-button span{font-size:12px;line-height:1.5;color:#677d93}.entry-role-button:hover,.demo-account-button:hover{background:#eff7fc;border-color:#84b4c9;box-shadow:0 4px 12px #1c526514;transform:translateY(-1px)}.entry-role-button:focus-visible,.demo-account-button:focus-visible,summary:focus-visible,a:focus-visible,button:focus-visible{outline:3px solid #3c98ba;outline-offset:3px}.entry-manual{margin:21px 0 0;padding-top:18px;border-top:1px solid #e0e8f1}.entry-manual summary{cursor:pointer;color:#3a5874;font-size:14px;font-weight:600;min-height:32px}.entry-manual[open] summary{margin-bottom:16px}.entry-form{display:grid;gap:14px;margin:0}.entry-field{display:grid;gap:6px}.entry-field label,.demo-accounts>.field-label{font-size:13px;font-weight:600;color:#3b556e}.entry-field input,.demo-company-choice{width:100%;min-height:44px;padding:10px 12px;border:1px solid #cad8e7;border-radius:9px;background:#fff;color:#172c46;outline:none;box-shadow:0 1px 2px #18314f05}.entry-field input:focus,.demo-company-choice:focus{border-color:#2f8eab;box-shadow:0 0 0 3px #318fb51c}.demo-accounts>.field-label{display:block;margin-bottom:6px}.demo-company-choice{margin-bottom:13px}.entry-submit{display:block;width:100%;min-height:46px;padding:10px 15px;border:1px solid #10768a;border-radius:9px;background:#10768a;color:#fff;font-weight:650;cursor:pointer}.entry-submit:hover{background:#0b6274}.entry-help{margin:18px 0 0;color:#6a7f93;font-size:12px;line-height:1.65}.entry-guide{display:inline-block;min-height:32px;margin-top:9px;font-size:13px;font-weight:600}.entry-error{margin:0 0 17px;padding:12px 14px;border:1px solid #f0bfc8;border-radius:9px;color:#9f2441;background:#fff3f5;font-size:13px}.entry-attribution{grid-column:1/-1}.crm-entry #wdsr-attribution{margin:0!important;padding:19px 24px!important;background:#f8fafc!important;color:#465f77!important;border-top:1px solid #dfe7f0!important;font-size:12px!important;line-height:1.65!important}.crm-entry #wdsr-attribution a{color:#17647e!important}.crm-entry [hidden]{display:none!important}button:disabled{opacity:.6;cursor:not-allowed}.demo-form-notice{font-size:13px;color:#587087;margin:10px 0 0}@media(max-width:760px){body.crm-entry{padding:18px 14px;align-items:start}.entry-card{grid-template-columns:1fr;border-radius:19px}.entry-intro{padding:27px 24px;border-right:0;border-bottom:1px solid #dfe7f0}.entry-brand{margin-bottom:17px}.entry-logo,.entry-logo img,.entry-logo svg{width:60px;height:60px}.entry-logo{flex-basis:60px}.entry-intro h1{font-size:29px}.entry-tagline{font-size:19px}.entry-description{margin:11px 0 20px;font-size:14px}.entry-features{gap:12px}.entry-feature p{font-size:12px}.entry-company{margin-top:18px;padding-top:13px}.entry-panel{padding:27px 24px;min-height:0}.entry-panel h2{font-size:23px}.entry-attribution{grid-column:auto}}@media(max-width:390px){body.crm-entry{padding:12px 10px}.entry-intro,.entry-panel{padding:23px 19px}.entry-role-button,.demo-account-button{padding:10px 11px}.entry-role-button strong,.demo-account-button strong{font-size:13px}}@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style></head><body class="crm-entry"><main class="entry-shell"><div class="entry-card"><section class="entry-intro"><div class="entry-brand"><div class="entry-logo"><img src="<?= htmlspecialchars($baseUrl) ?>/assets/tendercrm-mark.svg" width="76" height="76" alt="Логотип TenderCRM"></div><div><p class="entry-kicker">Тендеры и договоры</p><span class="entry-version">Версия <?= htmlspecialchars(trim(file_get_contents(__DIR__.'/VERSION'))) ?></span></div></div><h1>TenderCRM</h1><p class="entry-tagline">Вся работа по сделке — рядом.</p><p class="entry-description">Тендеры, договоры и гарантии — от первой заявки до завершения обязательств.</p><ol class="entry-features"><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">1</span><div><strong>Тендеры и заказчики</strong><p>Реестры закупок, контакты и документы по каждой сделке.</p></div></li><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">2</span><div><strong>Договоры и гарантии</strong><p>Сроки, суммы и обязательства в связанном рабочем процессе.</p></div></li><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">3</span><div><strong>Работа команды</strong><p>Права сотрудников, история действий и контроль исполнения.</p></div></li></ol></section><section class="entry-panel" aria-labelledby="entry-heading"><?php if (is_public_demo()): ?><h2 id="entry-heading">Выберите кабинет</h2><p class="entry-lead">Посмотрите систему изнутри: откройте рабочее место своей роли.</p><div class="entry-notice" role="note"><strong>Публичная демоверсия — только просмотр</strong>Все компании, люди и документы вымышлены. Сохранение, удаление и загрузка файлов отключены.</div><?php else: ?><h2 id="entry-heading">Вход в систему</h2><p class="entry-lead">Рабочее пространство вашей организации.</p><?php endif; ?>
<?php if (!empty($error)): ?><div class="entry-error" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (is_public_demo()): ?><div class="entry-role-grid entry-role-grid--three">
<?php foreach(['demo.admin'=>['Администратор','Настройки, пользователи и все разделы'],'demo.manager'=>['Руководитель','Обзор сделок, сроки и работа команды'],'demo.user'=>['Сотрудник','Назначенные документы и ежедневная работа']] as $account=>$item): ?><form method="post" action="<?= htmlspecialchars($baseUrl) ?>/"><?= csrf_field() ?><input type="hidden" name="login" value="<?= htmlspecialchars($account) ?>"><input type="hidden" name="password" value="Demo-ReadOnly-2026!"><button class="entry-role-button" type="submit" <?= $is_blocked ? 'disabled' : '' ?>><strong><?= htmlspecialchars($item[0]) ?></strong><span><?= htmlspecialchars($item[1]) ?></span></button></form><?php endforeach; ?></div><details class="entry-manual" <?= !empty($error) ? 'open' : '' ?>><summary>Войти с паролем</summary><?php endif; ?>
<form class="entry-form" method="post" action="<?= htmlspecialchars($baseUrl) ?>/"><?= csrf_field() ?><div class="entry-field"><label for="login">Логин</label><input id="login" type="text" name="login" autocomplete="username" maxlength="100" value="<?= htmlspecialchars((string)($_POST['login'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required <?= $is_blocked ? 'disabled' : '' ?>></div><div class="entry-field"><label for="password">Пароль</label><input id="password" type="password" name="password" autocomplete="current-password" required <?= $is_blocked ? 'disabled' : '' ?>></div><button class="entry-submit" type="submit" <?= $is_blocked ? 'disabled' : '' ?>><?= $is_blocked ? 'Вход временно ограничен' : 'Войти в систему' ?></button></form><?php if(is_public_demo()): ?></details><?php endif; ?><p class="entry-help">Доступ к рабочей установке предоставляет администратор вашей организации.</p><a class="entry-guide" href="<?= htmlspecialchars($baseUrl) ?>/instruction.php">Руководство по CRM</a></section><div class="entry-attribution"><?= tender_attribution_html('login') ?></div></div></main></body></html>
