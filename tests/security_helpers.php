<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/security.php';
$checks = 0;
function verify(bool $condition, string $message): void {
    global $checks;
    if (!$condition) throw new RuntimeException($message);
    $checks++;
}
$GLOBALS['baseUrl'] = 'https://crm.example.test';
$_SESSION = [];
verify(!hasAccess('tenders'), 'Anonymous access must be denied');
$_SESSION['user'] = ['role' => 'Пользователь', 'access_tenders' => 1];
verify(hasAccess('tenders') && !hasAccess('customers') && !hasAccess('settings'), 'Individual section permissions');
$_SESSION['user'] = ['role' => 'Руководитель'];
verify(hasAccess('tenders') && !hasAccess('settings'), 'Manager cannot manage settings');
$_SESSION['user'] = ['role' => 'Администратор'];
verify(hasAccess('settings'), 'Administrator settings access');
$_SESSION['user'] = ['role' => 'executor'];
verify(!hasAccess('tenders'), 'Legacy role fails closed');
verify(route_section('users/edit.php') === 'settings', 'User administration is privileged');
verify(route_section('responsible_persons/card_print.php') === 'customers', 'Contacts inherit customer permission');
verify(route_section('contracts/customer_search.php') === 'contracts', 'Search endpoint requires its section');
$token = csrf_token();
verify(strlen($token) === 64 && csrf_token() === $token, 'CSRF token is stable and random-sized');
verify(str_contains(csrf_field(), $token), 'Rendered token matches session');
$_POST['csrf_token'] = $token;
csrf_validate_request();
verify(true, 'Valid form CSRF token');
$_POST = []; $_SERVER['HTTP_X_CSRF_TOKEN'] = $token;
csrf_validate_request();
verify(true, 'Valid JSON header token');
unset($_SERVER['HTTP_X_CSRF_TOKEN']);
verify(normalize_document_path('uploads/techdocs/test.zip') === 'tenders/uploads/techdocs/test.zip', 'Legacy tender prefix');
verify(normalize_document_path('/contracts/dogovora/%D1%82%D0%B5%D1%81%D1%82.pdf') === 'contracts/dogovora/тест.pdf', 'Legacy encoded name');
verify(normalize_document_path('https://crm.example.test/contracts/dogovora/test.pdf') === 'contracts/dogovora/test.pdf', 'Own absolute URL');
foreach (['../config.php','contracts/dogovora/../../config.php','contracts/dogovora/%2e%2e%2fconfig.php','contracts/dogovora/test%00.pdf','contracts/dogovora/a\\b.pdf','https://evil.test/contracts/dogovora/a.pdf','//evil.test/a','backups/secret.sql','tenders/uploads/techdocs/nested/a.zip'] as $invalid) {
    $rejected = false;
    try { normalize_document_path($invalid); } catch (InvalidArgumentException $e) { $rejected = true; }
    verify($rejected, 'Invalid document path must be rejected');
}
verify(str_starts_with(documentUrl('/contracts/dogovora/test.pdf'), 'https://crm.example.test/download.php?file='), 'Documents use authorized download endpoint');
verify(documentUrl('../config.php') === '#', 'Invalid rendered link fails closed');
$testRoot = sys_get_temp_dir() . '/tendercrm-security-' . bin2hex(random_bytes(8));
putenv('TENDERCRM_STORAGE_DIR=' . $testRoot);
$_SERVER['REMOTE_ADDR'] = '192.0.2.25';
try {
    verify(!login_rate_limit('fixture-user'), 'Fresh account is not blocked');
    verify(count(glob($testRoot . '/rate-limit/*.json') ?: []) === 0, 'Check-only requests never allocate missing key files');
    login_rate_limit('missing-clear-user', false, true);
    verify(count(glob($testRoot . '/rate-limit/*.json') ?: []) === 0, 'Clearing a missing key never creates it');
    for ($i = 0; $i < 10; $i++) login_rate_limit('fixture-user', true);
    $_SESSION = [];
    verify(login_rate_limit('fixture-user'), 'Rate limiting survives session reset');
    login_rate_limit('fixture-user', false, true);
    verify(!login_rate_limit('fixture-user'), 'Successful authentication clears account limiter');
    file_put_contents($testRoot . '/rate-limit/' . hash('sha256','user:fixture-user') . '.json', json_encode(array_fill(0,10,time()-901)));
    verify(!login_rate_limit('fixture-user'), 'Expired rate limits are removed');
    $ipFile = $testRoot . '/rate-limit/' . hash('sha256', 'ip:192.0.2.25') . '.json';
    file_put_contents($ipFile, json_encode(array_fill(0,30,time())));
    $beforeFiles = count(glob($testRoot . '/rate-limit/*.json') ?: []);
    for ($i=0;$i<20;$i++) verify(login_rate_limit('blocked-random-user-'.$i), 'Blocked IP remains blocked across user names');
    verify(count(glob($testRoot . '/rate-limit/*.json') ?: []) === $beforeFiles, 'Blocked IP cannot allocate random user files');
    verify(login_rate_limit('blocked-record-user', true), 'Recording at a blocked IP also short-circuits');
    verify(!is_file($testRoot . '/rate-limit/' . hash('sha256','user:blocked-record-user') . '.json'), 'No user key is created after blocked IP');
    $rejected = false;
    try { storage_path('../config.php'); } catch (InvalidArgumentException $e) { $rejected = true; }
    verify($rejected, 'Storage helper rejects traversal');
} finally {
    foreach (glob($testRoot . '/rate-limit/*.json') ?: [] as $file) unlink($file);
    if (is_dir($testRoot . '/rate-limit')) rmdir($testRoot . '/rate-limit');
    if (is_dir($testRoot)) rmdir($testRoot);
}
echo "Security helper checks passed: $checks\n";
