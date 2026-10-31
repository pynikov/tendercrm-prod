<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../app/business_ui.php';
business_ui_render_card($pdo,'responsible_persons',false);
