<?php
declare(strict_types=1);
function app_abort(int $status, string $message = 'Запрос отклонен'): never {
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    echo $message;
    exit;
}
function storage_path(string $relative = ''): string {
    $root = rtrim((string)(getenv('TENDERCRM_STORAGE_DIR') ?: dirname(__DIR__, 2) . '/tendercrm-storage'), '/\\');
    if ($relative !== '' && (str_contains($relative, '..') || preg_match('/[\\\\\x00-\x1f]/', $relative) || str_starts_with($relative, '/'))) throw new InvalidArgumentException('Недопустимый путь хранилища');
    return $root . ($relative !== '' ? '/' . $relative : '');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}
function csrfField(): string { return csrf_field(); }
function csrf_validate_request(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) app_abort(403, 'Ошибка безопасности. Обновите страницу и повторите запрос.');
}
function hasAction(string $section, string $action = 'read'): bool {
    $user = $_SESSION['user'] ?? null;
    if (!$user || !in_array($action, ['read','write','delete'], true)) return false;
    if ($section === 'responsible_persons') $section = 'customers';
    if ($section === 'users') $section = 'settings';
    if (!in_array($section, ['settings','tenders','customers','executors','contracts','bank_guarantees','commercial_offers','profile'], true)) return false;
    if ($action !== 'read' && getenv('TENDERCRM_READ_ONLY_DEMO') === '1') return false;
    if ($section === 'profile') return true;
    if ($action !== 'read' && (int)($user['is_read_only'] ?? 0) === 1) return false;
    if (($user['role'] ?? '') === 'Администратор') return true;
    if ($section === 'settings') return false;
    if (($user['role'] ?? '') === 'Руководитель') return true;
    if (($user['role'] ?? '') !== 'Пользователь' || (int)($user['access_' . $section] ?? 0) !== 1) return false;
    return $action === 'read' || (int)($user['access_' . $section . '_' . $action] ?? 0) === 1;
}
function hasAccess(string $section): bool { return hasAction($section, 'read'); }
function is_public_demo(): bool {
    return getenv('TENDERCRM_READ_ONLY_DEMO') === '1' && getenv('TENDERCRM_PUBLIC_DEMO_ACCOUNTS') === '1';
}
/** Demo visitors can inspect disabled forms; this never grants a write action. */
function hasFormAccess(string $section): bool {
    return hasAction($section, 'write') || (is_public_demo() && hasAction($section, 'read'));
}
function requireAction(string $section, string $action = 'read'): void {
    if (!hasAction($section, $action)) app_abort(403, 'У вас нет права на это действие');
}
function requireAccess(string $section, string $redirectUrl = '/index.php'): void {
    if (!hasAccess($section)) app_abort(403, 'У вас нет доступа к этому разделу');
}
function request_route(): string {
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $root = str_replace('\\', '/', dirname(__DIR__));
    if ($script !== '' && str_starts_with(strtolower($script), strtolower($root . '/'))) return substr($script, strlen($root) + 1);
    return ltrim((string)($_SERVER['SCRIPT_NAME'] ?? ''), '/');
}
function route_section(string $route): ?string {
    $module = explode('/', $route)[0];
    if ($module === 'responsible_persons') return 'customers';
    if (in_array($module, ['tenders', 'customers', 'executors', 'contracts', 'bank_guarantees', 'commercial_offers'], true)) return $module;
    if (in_array($module, ['settings', 'users'], true) || in_array($route, ['settings.php', 'download_backup.php', 'sync_executors.php', 'fix-permissions.php'], true)) return 'settings';
    return null;
}
function destroy_login_session(): void {
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
        session_destroy();
    }
}
function enforce_request_security(PDO $pdo): void {
    // Also guard direct dispatch paths before authentication or write handlers.
    try { TenderAttribution::verify(); } catch (Throwable $error) { TenderAttribution::fail(); }
    if (PHP_SAPI === 'cli') return;
    $route = request_route();
    if ($route === 'config.php' || str_ends_with($route, '/config.php') || str_starts_with($route, 'app/') || $route === 'setup.php') app_abort(404, 'Страница не найдена');
    $rootLogin = $route === 'index.php'
        && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD', 'POST'], true)
        && parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) === '/';
    $public = $rootLogin || in_array($route, ['login.php', 'health.php', 'favicon.php'], true);
    if (!empty($_SESSION['user']['id'])) {
        $stmt = $pdo->prepare('SELECT u.*, e.status AS linked_employee_status, e.archived_at AS linked_employee_archived_at, e.record_state AS linked_employee_state FROM users u LEFT JOIN executors e ON e.id = u.executor_id WHERE u.id = ?');
        $stmt->execute([(int)$_SESSION['user']['id']]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);
        $expired = time() - (int)($_SESSION['last_activity'] ?? 0) > 1800 || time() - (int)($_SESSION['authenticated_at'] ?? 0) > 28800;
        $employeeUnavailable = $current && !empty($current['executor_id']) && (($current['linked_employee_status'] ?? '') !== 'Работает' || !empty($current['linked_employee_archived_at']) || ($current['linked_employee_state'] ?? '') !== 'active');
        if (!$current || !(int)$current['is_active'] || $employeeUnavailable || $expired || !hash_equals((string)($_SESSION['password_version'] ?? ''), hash('sha256', (string)$current['password']))) {
            destroy_login_session();
            if (!$public) { header('Location: ' . $GLOBALS['baseUrl'] . '/', true, 303); exit; }
            session_id('');
            session_start();
        } else {
            unset($current['password']);
            $current['login'] = $current['username'];
            $_SESSION['user'] = $current;
            $_SESSION['last_activity'] = time();
        }
    }
    if (!$public && empty($_SESSION['user'])) { header('Location: ' . $GLOBALS['baseUrl'] . '/', true, 303); exit; }
    if (!$public && ($section = route_section($route))) requireAccess($section);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $postMax = ini_get('post_max_size');
    $postBytes = (int)$postMax;
    $unit = strtolower(substr((string)$postMax, -1));
    if ($unit === 'g') $postBytes *= 1024 * 1024 * 1024;
    elseif ($unit === 'm') $postBytes *= 1024 * 1024;
    elseif ($unit === 'k') $postBytes *= 1024;
    if ($method === 'POST' && $postBytes > 0 && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > $postBytes) app_abort(413, 'Размер запроса превышает допустимый предел');
    $postOnly = str_ends_with($route, '/delete.php') || in_array($route, ['archive.php', 'users/toggle.php', 'logout.php', 'sync_executors.php', 'fix-permissions.php', 'settings/clean_orphaned_files.php', 'settings/dict_handler.php'], true);
    if ($postOnly && $method !== 'POST') { header('Allow: POST'); app_abort(405, 'Для операции требуется POST'); }
    if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) { header('Allow: GET, HEAD, POST'); app_abort(405); }
    if (!$public && ($section = route_section($route))) {
        $action = $method === 'POST' ? (str_ends_with($route, '/delete.php') ? 'delete' : 'write') : (preg_match('~/(?:create|edit)\.php$~', $route) && !is_public_demo() ? 'write' : 'read');
        requireAction($section, $action);
    }
    if ($method === 'POST' && !$rootLogin && !in_array($route, ['login.php','logout.php'], true) && ((($route !== 'profile.php') && (int)($_SESSION['user']['is_read_only'] ?? 0) === 1) || getenv('TENDERCRM_READ_ONLY_DEMO') === '1')) app_abort(403, 'Демонстрационная учетная запись доступна только для просмотра');
    if ($method === 'POST') csrf_validate_request();
    if ($method === 'POST' && !$rootLogin && !in_array($route, ['login.php', 'logout.php'], true)) acquire_operation_lock();
}
/** Coordinate HTTP file/DB mutations with a consistent full SQL + storage backup. */
function acquire_operation_lock(): void {
    if (isset($GLOBALS['tendercrm_operation_lock'])) return;
    $path = storage_path('.operations.lock');
    if (is_link($path)) app_abort(503, 'Хранилище временно недоступно');
    $new = !is_file($path);
    $lock = @fopen($path, 'c');
    if (!$lock) app_abort(503, 'Хранилище временно недоступно');
    if ($new) @chmod($path, 0660);
    if (!flock($lock, LOCK_SH | LOCK_NB)) {
        fclose($lock);
        header('Retry-After: 30');
        app_abort(503, 'Выполняется резервное копирование. Повторите операцию через 30 секунд.');
    }
    $GLOBALS['tendercrm_operation_lock'] = $lock;
    register_shutdown_function(static function () use ($lock): void {
        if (is_resource($lock)) { flock($lock, LOCK_UN); fclose($lock); }
    });
}
function normalize_document_path(string $path): string {
    $base = rtrim((string)($GLOBALS['baseUrl'] ?? ''), '/');
    if ($base !== '' && str_starts_with($path, $base . '/')) $path = substr($path, strlen($base));
    if (preg_match('~^(?:https?:)?//~i', $path)) throw new InvalidArgumentException('Внешний путь запрещен');
    $path = ltrim(rawurldecode($path), '/');
    if (str_starts_with($path, 'uploads/')) $path = 'tenders/' . $path;
    if (!preg_match('~^(tenders/uploads/(?:techdocs|zayavka|protokoly)/|contracts/dogovora/|bank_guarantees/guarantees/|commercial_offers/docs/)[^/\\\\\x00-\x1f]+$~u', $path) || str_contains($path, '..')) throw new InvalidArgumentException('Недопустимый путь документа');
    return $path;
}
function documentUrl(string $path): string {
    try { $path = normalize_document_path($path); } catch (InvalidArgumentException $e) { return '#'; }
    return $GLOBALS['baseUrl'] . '/download.php?file=' . rawurlencode($path);
}
/** Process-safe limiter: only hashed keys are stored, never user names or IPs. */
function login_rate_limit(string $login, bool $record = false, bool $clear = false): bool {
    $dir = storage_path('rate-limit');
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) throw new RuntimeException('Не удалось открыть счетчик входа');
    $keys = ['ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli'), 'user:' . mb_strtolower($login)];
    foreach ($keys as $key) {
        $file = $dir . '/' . hash('sha256', $key) . '.json';
        // A check or successful-login cleanup must not allocate attacker-chosen user files.
        if (!$record && !is_file($file)) continue;
        $fp = @fopen($file, $record ? 'c+' : 'r+');
        if (!$fp && !$record && !is_file($file)) continue;
        if (!$fp || !flock($fp, LOCK_EX)) throw new RuntimeException('Не удалось заблокировать счетчик входа');
        try {
            $data = json_decode(stream_get_contents($fp) ?: '[]', true) ?: [];
            if (!is_array($data)) $data = [];
            $times = array_values(array_filter($data, static fn($t) => is_int($t) && $t > time() - 900));
            $limit = str_starts_with($key, 'ip:') ? 30 : 10;
            if ($clear && str_starts_with($key, 'user:')) $times = [];
            else {
                // IP is checked first: once blocked, do not even open a new user-key file.
                if (count($times) >= $limit) return true;
                if ($record) $times[] = time();
            }
            ftruncate($fp, 0); rewind($fp); fwrite($fp, json_encode($times));
        } finally { flock($fp, LOCK_UN); fclose($fp); }
    }
    return false;
}
function protect_last_administrator(PDO $pdo, int $id, bool $willRemainAdmin): void {
    // Run inside the mutation transaction to serialize simultaneous admin changes.
    $admins = $pdo->query("SELECT id FROM users WHERE role = 'Администратор' AND is_active = 1 AND is_read_only = 0 FOR UPDATE")->fetchAll(PDO::FETCH_COLUMN);
    if (!$willRemainAdmin && in_array($id, array_map('intval', $admins), true) && count($admins) <= 1) throw new RuntimeException('Нельзя отключить или удалить последнего активного администратора');
}
/** Keep the explicit employee/account link consistent inside the caller's transaction. */
function synchronize_executor_identity(PDO $pdo, array $user, string $username, ?string $passwordHash = null): void {
    // Compatibility only: users is the sole credential source. Legacy employee
    // credentials are immutable historical fields and must never be mirrored.
}
class AuthenticationRejected extends RuntimeException {}
function app_password_hash(#[\SensitiveParameter] string $password):string {
    if(str_contains($password,"\0"))throw new InvalidArgumentException('Пароль не может содержать нулевой символ.');
    return password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);
}
function app_password_needs_rehash(string $hash):bool {
    $info=password_get_info($hash);
    // Do not downgrade stronger existing bcrypt hashes when PHP defaults differ.
    if(($info['algoName']??'')==='bcrypt')return (int)($info['options']['cost']??0)<12;
    return password_needs_rehash($hash,PASSWORD_BCRYPT,['cost'=>12]);
}
function login_dummy_hash():string {
    // Non-account placeholder; fixed bcrypt12 on every supported PHP runtime.
    return '$2y$12$fVTjxwoeCbnbjfC8iagSzOlOIbkvD8ZA6BpHGwd.Ac.3xmc674bxO';
}
require_once __DIR__ . '/view_helpers.php';
require_once __DIR__ . '/audit.php';
