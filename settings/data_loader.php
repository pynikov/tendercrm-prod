<?php
/**
 * data_loader.php — загрузка данных для страницы настроек
 */

// Загружаем все SEO настройки для отображения в форме
$seoSettings = [];
try {
    $stmtSeo = $pdo->query("SELECT * FROM seo_settings ORDER BY id");
    $seoSettings = $stmtSeo->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $seoSettings = [];
}

// Загружаем настройки платформы
$platformSettings = [
    'company_name' => 'TenderCRM',
    'favicon_path' => '/favicon.ico'
];
try {
    $stmtPlatform = $pdo->query("SELECT `key`, value FROM app_settings WHERE `key` IN ('company_name', 'favicon_path')");
    while ($row = $stmtPlatform->fetch(PDO::FETCH_ASSOC)) {
        $platformSettings[$row['key']] = $row['value'];
    }
} catch (PDOException $e) {
    // используем значения по умолчанию
}

// Убеждаемся, что favicon_path начинается с /
if (!empty($platformSettings['favicon_path']) && $platformSettings['favicon_path'][0] !== '/') {
    $platformSettings['favicon_path'] = '/' . $platformSettings['favicon_path'];
}

require_once dirname(__DIR__) . '/pagination.php';
$usersPerPage = paginationPerPage($_GET['per_page'] ?? null);
$usersTotal = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$usersTotalPages = max(1, (int)ceil($usersTotal / $usersPerPage));
$usersPage = min(paginationPage($_GET['users_page'] ?? 1), $usersTotalPages);
$usersOffset = ($usersPage - 1) * $usersPerPage;

// Получаем страницу пользователей с информацией об исполнителях
$sql = "
    SELECT
        u.id,
        u.username,
        u.role,
        u.is_active,
        u.is_read_only,
        u.revision,
        u.created_at,
        e.fio_ispolnitelya,
        e.dolzhnost_ispolnitelya,
        e.email,
        e.telefon
    FROM users u
    LEFT JOIN executors e ON u.executor_id = e.id
    ORDER BY
        CASE u.role
            WHEN 'Администратор' THEN 1
            WHEN 'Руководитель' THEN 2
            WHEN 'Пользователь' THEN 3
        END,
        u.username, u.id
    LIMIT {$usersPerPage} OFFSET {$usersOffset}
";

try {
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    $error = 'Не удалось загрузить пользователей. Проверьте журнал сервера.';
}

// Проверка прав на папки для загрузки документов
$uploadDirs = [
    'tenders/uploads' => 'Тендеры: общая папка загрузок',
    'tenders/uploads/techdocs' => 'Тендеры: техническая документация',
    'tenders/uploads/zayavka' => 'Тендеры: заявки на тендеры',
    'tenders/uploads/protokoly' => 'Тендеры: протоколы подведения итогов',
    'bank_guarantees/guarantees' => 'Банковские гарантии',
    'contracts/dogovora' => 'Договоры',
    'commercial_offers/docs' => 'Коммерческие предложения'
];

$dirPermissions = [];
$allPermissionsOk = true;

foreach ($uploadDirs as $dir => $description) {
    $fullPath = storage_path($dir);

    if (!file_exists($fullPath)) {
        $dirPermissions[$dir] = [
            'path' => $fullPath,
            'description' => $description,
            'exists' => false,
            'permissions' => null,
            'writable' => false,
            'owner' => null,
            'status' => 'error'
        ];
        $allPermissionsOk = false;
    } else {
        $perms = @substr(sprintf('%o', @fileperms($fullPath)), -3) ?: '000';
        $writable = @is_writable($fullPath);
        $owner = 'unknown';
        if (function_exists('posix_getpwuid') && function_exists('fileowner')) {
            $fileOwner = @fileowner($fullPath);
            if ($fileOwner !== false) {
                $ownerInfo = @posix_getpwuid($fileOwner);
                if ($ownerInfo !== false) {
                    $owner = $ownerInfo['name'];
                }
            }
        }

        $needsCorrection = !$writable || (PHP_OS_FAMILY !== 'Windows' && ((fileperms($fullPath) & 0002) !== 0));

        $dirPermissions[$dir] = [
            'path' => $fullPath,
            'description' => $description,
            'exists' => true,
            'permissions' => $perms,
            'writable' => $writable,
            'owner' => $owner,
            'status' => $needsCorrection ? 'warning' : 'ok'
        ];

        if ($needsCorrection) {
            $allPermissionsOk = false;
        }
    }
}

// Загружаем информацию о снимке целостности
$snapshotInfo = null;
$snapshotFile = storage_path('security/file_hashes.json');
if (file_exists($snapshotFile) && is_readable($snapshotFile)) {
    $snapshotData = @json_decode(@file_get_contents($snapshotFile), true);
    if ($snapshotData !== null) {
        $snapshotInfo = [
            'exists' => true,
            'created_at' => $snapshotData['created_at'] ?? 'Неизвестно',
            'created_by' => $snapshotData['created_by'] ?? 'Неизвестно',
            'total_files' => $snapshotData['total_files'] ?? 0,
            'file_size' => @filesize($snapshotFile) ?: 0,
            'permissions' => @substr(sprintf('%o', @fileperms($snapshotFile)), -4) ?: '0000'
        ];
    } else {
        $snapshotInfo = ['exists' => false, 'error' => 'Не удалось прочитать файл'];
    }
} else {
    $snapshotInfo = ['exists' => false];
}

// Загружаем список резервных копий
$backupDir = storage_path('backups');
$backups = [];
if (file_exists($backupDir) && is_readable($backupDir)) {
    $backupFiles = @glob($backupDir . '/backup_*.sql');
    if ($backupFiles !== false) {
        rsort($backupFiles);

        foreach ($backupFiles as $file) {
            $backups[] = [
                'filename' => basename($file),
                'path' => $file,
                'size' => @filesize($file) ?: 0,
                'created' => @filemtime($file) ?: 0,
                'permissions' => @substr(sprintf('%o', @fileperms($file)), -4) ?: '0000',
                'readable' => @is_readable($file)
            ];
        }
    }
}
