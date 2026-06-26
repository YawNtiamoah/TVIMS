<?php

$sName = "localhost";
$uName = "root";
$pass = "";
$db_name = "tvims_db";

try {
    $conn = new PDO("mysql:host=$sName;dbname=$db_name", $uName, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// === TRACCAR GPS SERVER CONFIG ===
if (!defined('TRACCAR_HOST')) define('TRACCAR_HOST', getenv('TRACCAR_HOST') ?: 'http://YOUR_VPS_IP:8082');
if (!defined('TRACCAR_EMAIL')) define('TRACCAR_EMAIL', getenv('TRACCAR_EMAIL') ?: 'admin@example.com');
if (!defined('TRACCAR_PASS')) define('TRACCAR_PASS', getenv('TRACCAR_PASS') ?: 'your_traccar_password');
