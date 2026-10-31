<?php
require_once __DIR__ . '/config.php';
destroy_login_session();
header('Location: ' . $baseUrl . '/', true, 303);
exit;
