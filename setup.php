<?php
// Diagnostics belong to deployment tools and are never exposed over HTTP.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/config.php';
$pdo->query('SELECT 1');
echo "Database connection: OK\n";
echo is_dir(storage_path()) && is_writable(storage_path()) ? "Private storage: OK\n" : "Private storage: configure directory and permissions\n";
