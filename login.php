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

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta name="robots" content="<?= $publicEntry ? 'index, follow' : 'noindex, nofollow, noarchive' ?>">
    <link rel="canonical" href="<?= htmlspecialchars($entryCanonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="TenderCRM">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($entryCanonical) ?>">
    <meta name="twitter:card" content="summary">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" href="<?= htmlspecialchars($baseUrl) ?>/favicon.php">
    <link rel="stylesheet" href="<?= getThemeCSS('main.css') ?>?v=<?= themeAssetVersion('main.css') ?>">
    <link rel="stylesheet" href="<?= getThemeCSS('login.css') ?>?v=<?= themeAssetVersion('login.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/app.css?v=<?= ui_asset_version(__DIR__ . '/assets/app.css') ?>">
</head>
<body class="theme-<?= htmlspecialchars(getActiveTheme()) ?> login-screen">

<main class="login-page">
    <div class="login-card<?= is_public_demo() ? ' login-card--demo' : '' ?>">
        <div class="login-header">
            <img src="<?= htmlspecialchars($baseUrl) ?>/assets/tendercrm-mark.svg?v=<?= ui_asset_version(__DIR__ . '/assets/tendercrm-mark.svg') ?>" width="80" height="80" alt="TenderCRM">
            <h1>TenderCRM</h1>
            <p>Авторизация в системе<br><small>Версия <?= htmlspecialchars(trim((string) file_get_contents(__DIR__ . '/VERSION')), ENT_QUOTES, 'UTF-8') ?></small></p>
        </div>

        <div class="login-body">
            <?php if (is_public_demo()): ?>
            <section class="demo-login" aria-labelledby="demo-heading">
                <h2 id="demo-heading">Посмотрите, как устроена система</h2>
                <p>Учебные данные, только просмотр. Выберите рабочее место.</p>
                <div class="demo-login-grid">
                    <?php foreach (['demo.admin'=>'Администратор','demo.manager'=>'Руководитель','demo.user'=>'Сотрудник'] as $demoLogin=>$demoLabel): ?>
                    <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/" class="demo-account-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="login" value="<?= htmlspecialchars($demoLogin) ?>">
                        <input type="hidden" name="password" value="Demo-ReadOnly-2026!">
                        <button type="submit" class="demo-login-button"<?= $is_blocked ? ' disabled' : '' ?>><?= htmlspecialchars($demoLabel) ?></button>
                    </form>
                    <?php endforeach; ?>
                </div>
                <p class="demo-login-note">Сохранение и загрузка файлов отключены. В собственной установке вы сможете работать без этих ограничений.</p>
            </section>
            <?php endif; ?>
            <?php if ($is_blocked): ?>
                <div class="alert alert-warning" role="alert">
                    ⚠️ Доступ временно заблокирован.<br>
                    Попробуйте через <?= ceil($block_time_remaining / 60) ?> мин.
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= htmlspecialchars($baseUrl) ?>/">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="form-group">
                    <label for="login">Логин</label>
                    <input
                        type="text"
                        name="login"
                        id="login"
                        class="form-input"
                        placeholder="Введите ваш логин"
                        value="<?= htmlspecialchars((string)($_POST['login'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                        autocomplete="username"
                        <?= $is_blocked ? 'disabled' : '' ?>
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-input"
                        placeholder="Введите ваш пароль"
                        required
                        autocomplete="current-password"
                        <?= $is_blocked ? 'disabled' : '' ?>
                    >
                </div>

                <button type="submit" class="btn-login" <?= $is_blocked ? 'disabled' : '' ?>>
                    <?= $is_blocked ? 'Заблокировано' : 'Войти в систему' ?>
                </button>
            </form>
        </div>

        <div class="login-footer">
            <span class="security-badge">Вход в рабочее пространство</span><br>
            <?= tender_attribution_html('login') ?>
        </div>
    </div>
</main>

</body>
</html>
