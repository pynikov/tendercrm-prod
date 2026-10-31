<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/audit.php';

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    exit;
}
function document_references(PDO $pdo, bool $lock = false): array {
    $references = [];
    $columns = ['tenders' => ['tekhnicheskaya_dokumentatsiya','dokumenty_podachi','protokoly_podvedeniya_itogov'], 'contracts' => ['dokumenty'], 'bank_guarantees' => ['dokumenty'], 'commercial_offers' => ['dokumenty']];
    foreach ($columns as $table => $fields) {
        $stmt = $pdo->query('SELECT `' . implode('`, `', $fields) . '` FROM `' . $table . '`' . ($lock ? ' FOR UPDATE' : ''));
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) foreach ($row as $raw) {
            $paths = json_decode((string)$raw, true);
            if (!is_array($paths)) $paths = preg_split('/[,|]/', (string)$raw);
            foreach ($paths as $path) {
                if (is_array($path)) $path = $path['path'] ?? '';
                if (!is_string($path) || trim($path) === '') continue;
                try { $references[normalize_document_path(trim($path))] = true; } catch (InvalidArgumentException $e) { }
            }
        }
    }
    return $references + audit_document_references($pdo, $lock);
}
function private_document_files(): array {
    $files = [];
    $root = realpath(storage_path());
    if (!$root) return [];
    $rootPrefix = rtrim(str_replace('\\', '/', $root), '/') . '/';
    foreach (['tenders/uploads/techdocs','tenders/uploads/zayavka','tenders/uploads/protokoly','contracts/dogovora','bank_guarantees/guarantees','commercial_offers/docs'] as $dir) {
        $directory = storage_path($dir);
        if (!is_dir($directory) || is_link($directory)) continue;
        foreach (new DirectoryIterator($directory) as $file) {
            if (!$file->isFile() || $file->isLink()) continue;
            $resolved = $file->getRealPath();
            if (!$resolved || !str_starts_with(str_replace('\\', '/', $resolved), $rootPrefix)) continue;
            $relative = $dir . '/' . $file->getFilename();
            try { normalize_document_path($relative); } catch (InvalidArgumentException $e) { continue; }
            $files[$relative] = ['path' => $resolved, 'mtime' => $file->getMTime()];
        }
    }
    return $files;
}
