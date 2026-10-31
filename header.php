<?php
/**
 * header.php — верхняя часть сайта (меню, проверка авторизации, логотип с версией, приветствие и т.д.)
 * Подключайте в начале каждой закрытой страницы.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/theme_config.php';
require_once __DIR__ . '/app/ui_helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверяем, не на login/logout ли мы находимся
$currentFile = basename($_SERVER['PHP_SELF']);
$allowedFiles = ['login.php', 'logout.php'];

if (!in_array($currentFile, $allowedFiles)) {
    // Если пользователь не авторизован, редирект
    if (!isset($_SESSION['user'])) {
        header("Location: $baseUrl/");
        exit;
    }
}

// Имя пользователя — без fallback на &laquo;Гость&raquo;
$userName = $_SESSION['user']['username'] ?? '';
$activeTheme = getActiveTheme();
$currentSection = explode('/', trim(parse_url($_SERVER['SCRIPT_NAME'] ?? '/', PHP_URL_PATH), '/'))[0] ?? '';
$defaultLabels = ['users' => ['Пользователи', 'Новый пользователь', 'Редактирование пользователя'], 'tenders' => ['Тендеры', 'Новый тендер', 'Редактирование тендера'], 'customers' => ['Заказчики', 'Новый заказчик', 'Редактирование заказчика'], 'executors' => ['Сотрудники', 'Новый сотрудник', 'Редактирование сотрудника'], 'responsible_persons' => ['Контактные лица', 'Новое контактное лицо', 'Редактирование контакта'], 'contracts' => ['Договоры', 'Новый договор', 'Редактирование договора'], 'bank_guarantees' => ['Банковские гарантии', 'Новая банковская гарантия', 'Редактирование гарантии'], 'commercial_offers' => ['Коммерческие предложения', 'Новое коммерческое предложение', 'Редактирование предложения']];
$actionName = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$labelIndex = in_array($actionName, ['create.php', 'add.php'], true) ? 1 : ($actionName === 'edit.php' ? 2 : 0);
$defaultHeading = $defaultLabels[$currentSection][$labelIndex] ?? ($currentSection === 'settings.php' ? 'Настройки системы' : 'TenderCRM');
if ($actionName === 'card.php') $defaultHeading = ['customers' => 'Карточка заказчика', 'executors' => 'Карточка сотрудника', 'responsible_persons' => 'Карточка контактного лица', 'tenders' => 'Карточка тендера'][$currentSection] ?? $defaultHeading;
$navigation = ['index.php' => ['Главная', null], 'tenders' => ['Тендеры', 'tenders'], 'customers' => ['Заказчики', 'customers'], 'responsible_persons' => ['Ответственные', 'customers'], 'executors' => ['Сотрудники', 'executors'], 'contracts' => ['Договоры', 'contracts'], 'bank_guarantees' => ['Гарантии', 'bank_guarantees'], 'commercial_offers' => ['Предложения', 'commercial_offers'], 'settings.php' => ['Настройки', 'settings']];  // Здесь можно подстроить под ваши данные

// Загружаем SEO настройки из базы данных
$seoData = null;
if (isset($pageKey)) {
    $stmtSeo = $pdo->prepare("SELECT * FROM seo_settings WHERE page_key = ?");
    $stmtSeo->execute([$pageKey]);
    $seoData = $stmtSeo->fetch(PDO::FETCH_ASSOC);
}

// Если SEO данные найдены, используем их, иначе используем переменные или значения по умолчанию
if ($seoData) {
    $pageTitle = $seoData['page_title'];
    $pageHeading = $seoData['h1_heading'];
    $metaDescription = $seoData['meta_description'];
    $metaKeywords = $seoData['meta_keywords'];
} else {
    // Если не задан pageTitle, используем значение по умолчанию
    if (!isset($pageTitle)) {
        $pageTitle = $defaultHeading . ' — TenderCRM';
    }
    if (!isset($pageHeading)) {
        $pageHeading = $defaultHeading;
    }
    if (!isset($metaDescription)) {
        $metaDescription = 'TenderCRM - профессиональная система управления тендерами, заказчиками, договорами и банковскими гарантиями';
    }
    if (!isset($metaKeywords)) {
        $metaKeywords = 'тендеры, crm, заказчики, договора, банковские гарантии, коммерческие предложения';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeywords) ?>">
    <meta name="author" content="TenderCRM">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <!-- Фавиконка -->
    <link rel="icon" href="<?= htmlspecialchars($baseUrl) ?>/favicon.php">
    <!-- Подключаем стили из активной темы -->
    <link rel="stylesheet" href="<?= getThemeCSS('main.css') ?>?v=<?= themeAssetVersion('main.css') ?>">
    <link rel="stylesheet" href="<?= getThemeCSS('pagination.css') ?>?v=<?= themeAssetVersion('pagination.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/app.css?v=<?= ui_asset_version(__DIR__ . '/assets/app.css') ?>">
    <script src="<?= htmlspecialchars($baseUrl) ?>/assets/app.js?v=<?= ui_asset_version(__DIR__ . '/assets/app.js') ?>" defer></script>
    <script src="<?= htmlspecialchars($baseUrl) ?>/assets/accessible-lookups.js?v=<?= ui_asset_version(__DIR__ . '/assets/accessible-lookups.js') ?>" defer></script>
    <?php if(is_public_demo()): ?><script src="<?= htmlspecialchars($baseUrl) ?>/assets/demo-preview.js?v=<?= ui_asset_version(__DIR__ . '/assets/demo-preview.js') ?>" defer></script><?php endif; ?>
</head>
<body class="theme-<?= htmlspecialchars($activeTheme) ?>" data-demo-preview="<?= is_public_demo()?'1':'0' ?>">
<a class="skip-link" href="#main-content">Перейти к содержимому</a>
<header class="main-header">
    <div class="header-inner">
        <div class="logo" aria-label="TenderCRM">
            <a class="brand-home" href="<?= htmlspecialchars($baseUrl . '/index.php') ?>" aria-label="TenderCRM — главная"><span class="logo-tender">Tender</span><span class="logo-crm">CRM</span></a>
            <small class="version"><span class="brand-subtitle">Система управления тендерами</span> <a href="<?= htmlspecialchars($baseUrl) ?>/instruction.php" class="instruction-link">Инструкция</a> <a href="<?= htmlspecialchars($baseUrl) ?>/profile.php" class="instruction-link">Мой профиль</a></small>
        </div>
        <button type="button" class="nav-toggle" aria-controls="primary-navigation" aria-expanded="false">Меню</button>
        <nav class="main-nav" id="primary-navigation" aria-label="Основная навигация">
            <ul>
                <?php foreach ($navigation as $section => [$label, $permission]): ?>
                    <?php if ($permission === null || hasAccess($permission)): ?>
                        <?php $target = str_ends_with($section, '.php') ? $section : $section . '/index.php'; ?>
                        <li><a href="<?= htmlspecialchars($baseUrl . '/' . $target) ?>"<?= ($currentSection === $section || ($section === 'settings.php' && $currentSection === 'users')) ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <li><form method="post" action="<?= htmlspecialchars($baseUrl) ?>/logout.php" class="nav-logout-form"><?= csrf_field() ?><button type="submit" class="nav-logout">Выйти<span class="sr-only"> из аккаунта <?= htmlspecialchars($userName) ?></span></button></form></li>
            </ul>
        </nav>
    </div>
</header>
<main class="content" id="main-content" tabindex="-1">
<?php if(getenv('TENDERCRM_READ_ONLY_DEMO')==='1'||!empty($_SESSION['user']['is_read_only'])): ?><div class="read-only-notice" role="status">Только чтение<?= getenv('TENDERCRM_READ_ONLY_DEMO')==='1'?' · Демонстрационный режим':'' ?>. Изменения записей недоступны.</div><?php endif; ?>
