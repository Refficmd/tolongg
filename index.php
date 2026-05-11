<?php
// index.php — Front Controller

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Bootstrap
require_once __DIR__.'/routes/web.php';

// Dispatch
dispatch($_SERVER['REQUEST_URI']);