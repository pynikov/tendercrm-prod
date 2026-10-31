<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/maintenance.php';
requireAccess('settings');
try {
    $files = private_document_files();
    $used = document_references($pdo);
    // New files are protected from cleanup while a business transaction is in flight.
    $orphans = [];
    foreach ($files as $relative => $info) if (!isset($used[$relative]) && $info['mtime'] < time() - 3600) $orphans[] = $relative;
    json_response(['success' => true, 'orphanedFiles' => $orphans, 'totalFiles' => count($files), 'usedFiles' => count($used)]);
} catch (Throwable $e) {
    error_log('TenderCRM orphan scan failed.');
    json_response(['success' => false, 'error' => 'Не удалось проверить файлы.'], 500);
}
