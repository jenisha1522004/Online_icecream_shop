<?php
// Configuration file with constants and settings
define('SITE_NAME', 'Sweet Scoops Ice Cream Parlour');
define('SITE_URL', 'http://localhost/IceCreamParlour');
define('ADMIN_EMAIL', 'admin@sweetscoops.com');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'icecream_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// File upload paths
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/IceCreamParlour/uploads/');
define('PRODUCT_IMAGE_PATH', 'assets/images/products/');

// Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>