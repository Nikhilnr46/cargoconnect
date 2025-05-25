<?php
// Absolute path to your project root
define('ROOT_PATH', realpath(dirname(__FILE__) . '/..'));

// Base URL (adjust if your site is in a subfolder)
$base_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/';
define('BASE_URL', $base_url);

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>