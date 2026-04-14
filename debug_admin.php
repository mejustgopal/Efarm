<?php
session_start();
$_SESSION['usr'] = 'ADMIN';
$_SESSION['admin_id'] = 1;
require_once __DIR__ . '/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    include 'admin/admin_home.php';
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage();
}
?>
