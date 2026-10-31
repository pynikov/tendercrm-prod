<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/ui_helpers.php';
$directory = sys_get_temp_dir() . '/tendercrm-assets-' . bin2hex(random_bytes(8));
if (!mkdir($directory, 0700)) throw new RuntimeException('Temporary fixture unavailable');
try {
    file_put_contents($directory . '/old.css', 'body{color:#111}');
    file_put_contents($directory . '/new.css', 'body{color:#222}');
    file_put_contents($directory . '/copy.css', 'body{color:#111}');
    touch($directory . '/old.css', 0);
    touch($directory . '/new.css', 0);
    touch($directory . '/copy.css', time());
    $old = ui_asset_version($directory . '/old.css');
    $checks = [
        $old !== ui_asset_version($directory . '/new.css'),
        $old === ui_asset_version($directory . '/copy.css'),
        (bool)preg_match('/^[a-f0-9]{16}$/D', $old),
        ui_employee_status_class('Работает') === 'status-active',
        ui_employee_status_class('Не работает') === 'status-inactive',
        ui_employee_status_class('Неизвестно') === 'status-default',
    ];
    if (in_array(false, $checks, true)) throw new RuntimeException('UI presentation regression');
    echo json_encode(['passed' => count($checks), 'failed' => 0], JSON_THROW_ON_ERROR) . PHP_EOL;
} finally {
    foreach (['old.css', 'new.css', 'copy.css'] as $name) @unlink($directory . '/' . $name);
    @rmdir($directory);
}
