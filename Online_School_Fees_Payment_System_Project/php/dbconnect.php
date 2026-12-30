<?php
//error_reporting(0);
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$siteName = "Cipet.in";

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define("BASE_URL", $scheme . "://" . $host . "/");

define('CF_ACCOUNT_ID', getenv('CF_ACCOUNT_ID') ?: '');
define('CF_D1_DATABASE_ID', getenv('CF_D1_DATABASE_ID') ?: '');
define('CF_API_TOKEN', getenv('CF_API_TOKEN') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'ofms');

date_default_timezone_set('Asia/Calcutta');

require_once __DIR__ . '/d1_client.php';

$conn = new D1Connection(CF_ACCOUNT_ID, CF_D1_DATABASE_ID, CF_API_TOKEN);
if ($conn->connect_error) {
    die("Failed to connect database " . $conn->connect_error);
}
