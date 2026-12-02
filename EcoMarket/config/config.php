<?php
declare(strict_types=1);
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecomarket');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/EcoMarket');
define('APP_NAME', 'EcoMarket');
if (session_status() === PHP_SESSION_NONE) session_start();
