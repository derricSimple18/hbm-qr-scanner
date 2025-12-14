<?php
if ($_SERVER['HTTP_HOST'] === 'localhost') {
    // LOCAL (XAMPP)
    $DB_HOST = 'localhost';
    $DB_NAME = 'hbm';
    $DB_USER = 'root';
    $DB_PASS = '';
} else {
    // INFINITYFREE (LIVE)
    $DB_HOST = 'sql301.infinityfree.com';
    $DB_NAME = 'if0_40668316_hbm_run';
    $DB_USER = 'if0_40668316';
    $DB_PASS = 'Fly1818Dog';
}

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die('Database connection error');
}
