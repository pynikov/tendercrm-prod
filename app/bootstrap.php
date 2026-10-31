<?php
declare(strict_types=1);
// Verify the signed attribution contract before sessions, configuration or database access.
try {
    require_once __DIR__ . '/attribution.php';
    TenderAttribution::bootstrap();
} catch (Throwable $error) {
    if (class_exists('TenderAttribution', false)) TenderAttribution::fail();
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store');
    exit('TenderCRM: восстановите подписанные файлы официальной сборки.');
}
// Installation is resolved before opening a connection or starting an application session.
$projectRoot = dirname(__DIR__);
require_once __DIR__ . '/installer.php';
$configurationUnavailable = static function (string $message): never {
    if (PHP_SAPI === 'cli') throw new RuntimeException($message);
    http_response_code(503);
    header('Cache-Control: no-store');
    if (defined('TENDERCRM_HEALTH_REQUEST')) {
        header('Content-Type: application/json; charset=utf-8');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') echo '{"status":"unavailable"}';
    } else {
        header('Content-Type: text/html; charset=utf-8');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Система недоступна — TenderCRM</title><body><main style="max-width:780px;margin:8vh auto;padding:24px;font:16px/1.6 system-ui"><h1>Не удалось открыть TenderCRM</h1><p>' . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p></main>' . tender_attribution_html('error') . '</body></html>';
        }
    }
    exit;
};
try {
    if (TenderInstaller::requiresSetup($projectRoot)) {
        if (PHP_SAPI !== 'cli' && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
            && !defined('TENDERCRM_HEALTH_REQUEST')) {
            header('Location: /install.php', true, 303);
            exit;
        }
        $configurationUnavailable('Сначала выполните установку: откройте главную страницу сайта в браузере.');
    }
    $configuredEnv = getenv('TENDERCRM_ENV_FILE');
    $envFile = $configuredEnv !== false ? (string)$configuredEnv : (TenderInstaller::installedEnvironment($projectRoot) ?? $projectRoot . '/.env');
    if ($configuredEnv !== false && (!is_file($envFile) || is_link($envFile))) {
        $configurationUnavailable('Файл настроек недоступен. Восстановите конфигурацию установки.');
    }
    $protectedSettings = null;
    if (is_file($envFile) && basename($envFile) === 'environment.php') {
        $protectedSettings = TenderInstallStorage::readEnvelope($projectRoot, $envFile);
    }
} catch (Throwable $error) {
    $configurationUnavailable('Не удалось прочитать настройки. Восстановите конфигурацию этой установки.');
}
require_once __DIR__ . '/security.php';
if (is_array($protectedSettings)) {
    foreach ($protectedSettings as $key => $value) if (getenv($key) === false) putenv($key . '=' . $value);
} elseif (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key); $value = trim($value);
        if (!preg_match('/^TENDERCRM_[A-Z0-9_]+$/', $key) || getenv($key) !== false) continue;
        if (strlen($value) >= 2 && (($value[0] === '"' && str_ends_with($value, '"')) || ($value[0] === "'" && str_ends_with($value, "'")))) $value = substr($value, 1, -1);
        putenv($key . '=' . $value);
    }
}
date_default_timezone_set(getenv('TENDERCRM_TIMEZONE') ?: 'Europe/Moscow');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
if(getenv('TENDERCRM_ERROR_LOG'))ini_set('error_log',(string)getenv('TENDERCRM_ERROR_LOG'));
error_reporting(E_ALL);
$baseUrl = rtrim((string)(getenv('TENDERCRM_BASE_URL') ?: ''), '/');
if ($baseUrl !== '' && !filter_var($baseUrl, FILTER_VALIDATE_URL)) throw new RuntimeException('TENDERCRM_BASE_URL должен быть абсолютным URL');
$storageRoot = storage_path();
if (!preg_match('~^(?:[A-Za-z]:[\\\\/]|/)~', $storageRoot)) throw new RuntimeException('TENDERCRM_STORAGE_DIR должен быть абсолютным путем');
if (!is_dir($storageRoot) && !mkdir($storageRoot, 0700, true) && !is_dir($storageRoot)) throw new RuntimeException('Не удалось создать приватное хранилище');
$resolvedStorage = str_replace('\\', '/', (string)realpath($storageRoot));
$resolvedProject = str_replace('\\', '/', (string)realpath(dirname(__DIR__)));
if ($resolvedStorage === '') $configurationUnavailable('Не удалось открыть хранилище установки.');
if (tender_install_path_inside($resolvedStorage, $resolvedProject)) {
    if (getenv('TENDERCRM_STORAGE_MODE') !== 'protected') $configurationUnavailable('Для внутреннего хранилища требуется подтверждённая защита.');
    try { TenderInstallStorage::assertInside($projectRoot, $resolvedStorage, (string)getenv('TENDERCRM_STORAGE_GUARD')); }
    catch (Throwable $error) { $configurationUnavailable('Защита внутреннего хранилища изменилась. Восстановите настройки установки.'); }
}
if (PHP_SAPI !== 'cli') {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (getenv('TENDERCRM_TRUST_PROXY') === '1' && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') || str_starts_with($baseUrl, 'https://');
    if(!defined('TENDERCRM_HEALTH_REQUEST')) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('tendercrm_session');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    if ($https) header('Strict-Transport-Security: max-age=31536000');
}
$dbHost = getenv('TENDERCRM_DB_HOST') ?: '127.0.0.1';
$dbPort = (int)(getenv('TENDERCRM_DB_PORT') ?: 3306);
$dbName = getenv('TENDERCRM_DB_NAME');
$dbUser = getenv('TENDERCRM_DB_USER');
$dbPass = getenv('TENDERCRM_DB_PASS');
if (!$dbName || !$dbUser || $dbPass === false) {
    if(defined('TENDERCRM_HEALTH_REQUEST')){http_response_code(503);header('Content-Type: application/json; charset=utf-8');echo '{"status":"unavailable"}';exit;}
    if (PHP_SAPI === 'cli') throw new RuntimeException('Задайте TENDERCRM_DB_NAME, TENDERCRM_DB_USER и TENDERCRM_DB_PASS');
    app_abort(503, 'Сервис не настроен. Обратитесь к администратору.');
}
try {
    $pdo = new PDO("mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    $sqlOffset = (new DateTimeZone(date_default_timezone_get()))->getOffset(new DateTimeImmutable('now'));
    $sqlTimezone = sprintf('%s%02d:%02d', $sqlOffset < 0 ? '-' : '+', intdiv(abs($sqlOffset), 3600), intdiv(abs($sqlOffset) % 3600, 60));
    $pdo->exec('SET SESSION time_zone = ' . $pdo->quote($sqlTimezone));
    $pdo->exec("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
} catch (PDOException $e) {
    error_log('TenderCRM database connection failed.');
    if(defined('TENDERCRM_HEALTH_REQUEST')){http_response_code(503);header('Content-Type: application/json; charset=utf-8');echo '{"status":"unavailable"}';exit;}
    if (PHP_SAPI === 'cli') throw new RuntimeException('Не удалось подключиться к БД');
    app_abort(503, 'Сервис временно недоступен.');
}
enforce_request_security($pdo);
