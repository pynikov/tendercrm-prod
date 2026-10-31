<?php
// Local development server only: php -S 127.0.0.1:8107 -t . deploy/router.php
// This router mirrors the production deny rules because PHP's server ignores .htaccess.
$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$path = str_replace('\\', '/', $path);
$deny = static function (): never { http_response_code(404); echo 'Not found'; exit; };
if (preg_match('~(?:^|/)(?:\.|\.\.|\.[^/]+)(?:/|$)|[\x00-\x1f]~', $path)) $deny();
$relative = ltrim($path, '/');
if ($relative === '') $relative = 'index.php';
if (preg_match('~^(?:app|resources|tests|database|deploy|bin|node_modules|backups|security|var|work)(?:/|$)~i', $relative)) $deny();
if (preg_match('~^(?:tenders/uploads|contracts/dogovora|bank_guarantees/guarantees|commercial_offers/docs)(?:/|$)~i', $relative)) $deny();
if (str_ends_with($relative, '/')) $relative .= 'index.php';
$root = dirname(__DIR__);
$file = realpath($root . '/' . $relative);
$rootPrefix = rtrim(str_replace('\\', '/', (string)realpath($root)), '/') . '/';
if (!$file || !is_file($file) || !str_starts_with(str_replace('\\', '/', $file), $rootPrefix)) $deny();
if (str_ends_with(strtolower($relative), '.php')) {
    $roots = ['index.php','install.php','login.php','logout.php','instruction.php','settings.php','download.php','download_backup.php','sync_executors.php','favicon.php','health.php','profile.php','history.php','archive.php'];
    $moduleRoute = preg_match('~^(?:tenders|customers|executors|contracts|bank_guarantees|commercial_offers|responsible_persons)/(?:index|create|edit|delete|card|card_print|search_customers|search_platforms|customer_search)\.php$~D', $relative);
    $userRoute = preg_match('~^users/(?:add|edit|delete|toggle)\.php$~D', $relative);
    $settingsRoute = in_array($relative, ['settings/dict_handler.php','settings/check_orphaned_files.php','settings/clean_orphaned_files.php'], true);
    if (!in_array($relative, $roots, true) && !$moduleRoute && !$userRoute && !$settingsRoute) $deny();
    return false;
}
if (!preg_match('~\.(?:css|js|png|jpe?g|gif|ico|webp|woff2?|ttf|svg)$~iD', $relative)
    && !preg_match('~^storage-check-[a-f0-9]{24}\.txt$~D', $relative)) $deny();
header('X-Content-Type-Options: nosniff');
return false;
