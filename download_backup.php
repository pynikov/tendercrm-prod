<?php
/**
 * download_backup.php — Защищенное скачивание резервных копий
 * Только для администраторов
 */

require_once __DIR__ . '/config.php';
// A public demo never exports authentication hashes or private audit payloads.
if (getenv('TENDERCRM_READ_ONLY_DEMO') === '1') app_abort(403, 'В демонстрации скачивание резервных копий недоступно.');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверка авторизации
if (!isset($_SESSION['user'])) {
    http_response_code(403);
    die('Доступ запрещен: необходима авторизация');
}

// Проверка прав администратора
if ($_SESSION['user']['role'] !== 'Администратор') {
    http_response_code(403);
    die('Доступ запрещен: недостаточно прав (требуется роль Администратор)');
}

// Получаем имя файла
$filename = $_GET['file'] ?? '';

if (!is_string($filename) || $filename === '') {
    http_response_code(400);
    die('Ошибка: не указано имя файла');
}

// Защита от path traversal
$filename = basename($filename);

// Проверяем, что это файл резервной копии
if (!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.sql$/', $filename)) {
    http_response_code(400);
    die('Ошибка: недопустимое имя файла');
}

// Путь к файлу
$backupDir = storage_path('backups');
$filePath = $backupDir . '/' . $filename;
$backupRoot = realpath($backupDir);
$storageRoot = realpath(storage_path());
$resolvedFile = realpath($filePath);
$within = static fn(string $path, string $root): bool => str_starts_with(str_replace('\\', '/', $path), rtrim(str_replace('\\', '/', $root), '/') . '/');
if (!$backupRoot || !$storageRoot || !$within($backupRoot, $storageRoot) || !$resolvedFile || !$within($resolvedFile, $backupRoot) || is_link($filePath) || !is_file($resolvedFile)) {
    app_abort(404, 'Резервная копия не найдена');
}
$filePath = $resolvedFile;

// Проверяем существование файла
if (!file_exists($filePath)) {
    http_response_code(404);
    die('Ошибка: файл не найден');
}

// Проверяем права доступа
if (!is_readable($filePath)) {
    http_response_code(403);
    die('Ошибка: нет доступа к файлу');
}

// Логируем скачивание
$logFile = $backupDir . '/download.log';
$logEntry = sprintf(
    "[%s] Пользователь %s скачал файл %s\n",
    date('Y-m-d H:i:s'),
    $_SESSION['user']['username'] ?? 'unknown',
    $filename
);
@file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);

$handle = fopen($filePath, 'rb');
if (!$handle) app_abort(500, 'Ошибка чтения файла');
$stat = fstat($handle);
if (session_status() === PHP_SESSION_ACTIVE) session_write_close();

// Отправляем файл
header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . $stat['size']);
header('Cache-Control: private, no-store');
header('Pragma: no-cache');
header('Expires: 0');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') fpassthru($handle);
fclose($handle);
exit;
