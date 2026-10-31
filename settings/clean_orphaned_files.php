<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/maintenance.php';
requireAccess('settings');
try {
    $input = json_decode(file_get_contents('php://input'), true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($input) || !isset($input['files']) || !is_array($input['files']) || count($input['files']) > 1000) json_response(['success'=>false,'error'=>'Некорректный список файлов.'],400);
    $requested = [];
    foreach ($input['files'] as $file) {
        if (!is_string($file)) json_response(['success'=>false,'error'=>'Некорректный путь документа.'],400);
        $requested[] = normalize_document_path($file);
    }
    $pdo->beginTransaction();
    $used = document_references($pdo, true);
    $files = private_document_files();
    // Validate the entire batch before deleting anything. The client list is never authoritative.
    foreach ($requested as $relative) {
        if (isset($used[$relative])) { $pdo->rollBack(); json_response(['success'=>false,'error'=>'Документ используется в записи. Обновите результаты проверки.'],409); }
        if (!isset($files[$relative])) { $pdo->rollBack(); json_response(['success'=>false,'error'=>'Документ не найден. Обновите результаты проверки.'],404); }
        if ($files[$relative]['mtime'] >= time()-3600) { $pdo->rollBack(); json_response(['success'=>false,'error'=>'Новые документы защищены от очистки в течение часа.'],409); }
    }
    $deleted = 0;
    foreach (array_unique($requested) as $relative) {
        if (!unlink($files[$relative]['path'])) throw new RuntimeException('File removal failed');
        $deleted++;
    }
    $pdo->commit();
    json_response(['success'=>true,'deleted'=>$deleted,'errors'=>[]]);
} catch (JsonException|InvalidArgumentException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_response(['success'=>false,'error'=>'Некорректный запрос.'],400);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('TenderCRM orphan cleanup failed.');
    json_response(['success'=>false,'error'=>'Не удалось завершить очистку. Повторите проверку файлов.'],500);
}
