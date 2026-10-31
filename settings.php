<?php
/** Admin settings workspace. All mutations are processed before any output. */
$pageKey = 'settings';
require_once __DIR__ . '/config.php';
requireAccess('settings');
require_once __DIR__ . '/theme_config.php';
require_once __DIR__ . '/settings/handlers.php';
require_once __DIR__ . '/settings/data_loader.php';

$settingsSections = [
    'users' => ['Пользователи', 'Учетные записи, роли и доступ сотрудников к разделам.', 'settings/tab_users.php'],
    'permissions' => ['Файлы и хранилище', 'Состояние каталогов, использование диска и параметры сервера.', 'settings/tab_permissions.php'],
    'dictionaries' => ['Справочники', 'Значения, которые используются в формах и реестрах.', 'settings/tab_dictionaries.php'],
    'templates' => ['Оформление', 'Выберите общее оформление рабочего пространства.', 'settings/tab_templates.php'],
    'seo' => ['Заголовки страниц', 'Названия и описания страниц в браузере и поисковой выдаче.', 'settings/tab_seo.php'],
    'platform' => ['Организация', 'Название компании и значок рабочего пространства.', 'settings/tab_platform.php'],
    'backup' => ['Резервные копии', 'Копии базы данных и контроль целостности файлов проекта.', 'settings/tab_backup.php'],
    'history' => ['Журнал действий', 'Изменения записей и доступа сотрудников.', 'settings/tab_history.php'],
];
$requestedSettingsTab = $_GET['tab'] ?? 'users';
$settingsTab = is_string($requestedSettingsTab) && isset($settingsSections[$requestedSettingsTab]) ? $requestedSettingsTab : 'users';
[$settingsSectionTitle, $settingsSectionDescription, $settingsPartial] = $settingsSections[$settingsTab];
require_once __DIR__ . '/header.php';
?>
<link rel="stylesheet" href="<?= htmlspecialchars(getThemeCSS('settings.css'), ENT_QUOTES, 'UTF-8') ?>?v=<?= themeAssetVersion('settings.css') ?>">
<link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/settings.css?v=<?= ui_asset_version(__DIR__ . '/assets/settings.css') ?>">
<script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/settings.js?v=<?= ui_asset_version(__DIR__ . '/assets/settings.js') ?>" defer></script>

<div class="settings-workspace" data-settings-readonly="<?= hasAction('settings','write')?'0':'1' ?>">
    <header class="settings-workspace-header">
        <p class="settings-eyebrow">Управление системой</p>
        <h1><?= htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Доступ сотрудников, справочники и параметры рабочего пространства.</p>
    </header>
    <?php foreach (['error' => 'error-message', 'success' => 'success-message', 'warning' => 'error-message'] as $flash => $class): if (!empty($_SESSION[$flash])): ?>
        <div class="<?= $class ?>" role="<?= $flash === 'success' ? 'status' : 'alert' ?>"><?= htmlspecialchars($_SESSION[$flash], ENT_QUOTES, 'UTF-8') ?></div>
    <?php unset($_SESSION[$flash]); endif; endforeach; ?>
    <div class="settings-layout">
        <nav class="settings-sidebar" aria-label="Разделы настроек">
            <p class="settings-nav-caption">Настройки</p>
            <div class="settings-navigation">
                <?php foreach ($settingsSections as $key => [$title]): ?>
                    <a class="settings-nav-link<?= $key === $settingsTab ? ' is-active' : '' ?>" data-tab="<?= $key ?>" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/settings.php?tab=<?= $key ?>"<?= $key === $settingsTab ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
            </div>
        </nav>
        <section class="settings-main" aria-labelledby="settings-section-heading">
            <header class="settings-section-header">
                <h2 id="settings-section-heading"><?= htmlspecialchars($settingsSectionTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= htmlspecialchars($settingsSectionDescription, ENT_QUOTES, 'UTF-8') ?></p>
                <p class="settings-unsaved-note" data-settings-unsaved role="status" hidden>Есть несохранённые изменения.</p>
            </header>
            <div id="<?= $settingsTab ?>-tab" class="settings-pane settings-pane--<?= $settingsTab ?> tab-content active">
                <?php require __DIR__ . '/' . $settingsPartial; ?>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
