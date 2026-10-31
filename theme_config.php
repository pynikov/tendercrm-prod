<?php
require_once __DIR__ . '/app/ui_helpers.php';
/** Read-only theme discovery. Schema changes belong to installation/migrations. */
function getActiveTheme(): string {
    global $pdo;
    static $theme;
    if ($theme !== null) return $theme;
    $theme = 'default';
    try {
        $value = $pdo->query("SELECT value FROM app_settings WHERE `key` = 'active_theme' LIMIT 1")->fetchColumn();
        if (is_string($value) && preg_match('/^[a-z0-9_-]+$/D', $value) && is_file(__DIR__ . '/themes/' . $value . '/main.css')) $theme = $value;
    } catch (PDOException $e) { error_log('Unable to read theme settings'); }
    return $theme;
}
function setActiveTheme($themeName): bool {
    global $pdo;
    if (!is_string($themeName) || !array_key_exists($themeName, getAvailableThemes())) return false;
    try {
        $stmt = $pdo->prepare("INSERT INTO app_settings (`key`, `value`) VALUES ('active_theme', ?) ON DUPLICATE KEY UPDATE `value` = ?");
        $stmt->execute([$themeName, $themeName]);
        return true;
    } catch (PDOException $e) { error_log('Unable to update theme settings'); return false; }
}
function getAvailableThemes(): array {
    $themes = [];
    foreach (glob(__DIR__ . '/themes/*', GLOB_ONLYDIR) ?: [] as $path) {
        $folder = basename($path);
        if (!preg_match('/^[a-z0-9_-]+$/D', $folder) || !is_file($path . '/main.css')) continue;
        $themes[$folder] = getThemeInfo($folder) + ['folder' => $folder];
    }
    return $themes;
}
function getThemeCSS($cssFile): string {
    global $baseUrl;
    $file = basename($cssFile);
    $theme = getActiveTheme();
    if (!is_file(__DIR__ . '/themes/' . $theme . '/' . $file)) $theme = 'default';
    return rtrim($baseUrl ?? '', '/') . '/themes/' . $theme . '/' . rawurlencode($file);
}
function themeFileExists($cssFile): bool {
    return is_file(__DIR__ . '/themes/' . getActiveTheme() . '/' . basename($cssFile));
}
function themeAssetVersion($cssFile): string {
    $theme = getActiveTheme();
    $file = __DIR__ . '/themes/' . $theme . '/' . basename($cssFile);
    if (!is_file($file)) $file = __DIR__ . '/themes/default/' . basename($cssFile);
    return ui_asset_version($file);
}
function getThemeInfo($themeName): array {
    $fallback = ['name' => ucfirst((string)$themeName), 'description' => 'Тема оформления TenderCRM', 'author' => 'TenderCRM', 'version' => '1.0.0', 'preview' => 'preview.png'];
    if (!is_string($themeName) || !preg_match('/^[a-z0-9_-]+$/D', $themeName)) return $fallback;
    $file = __DIR__ . '/themes/' . $themeName . '/theme_info.json';
    if (!is_file($file)) return $fallback;
    $info = json_decode(file_get_contents($file), true);
    return is_array($info) ? array_intersect_key($info, $fallback) + $fallback : $fallback;
}
