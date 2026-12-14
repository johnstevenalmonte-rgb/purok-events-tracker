<?php
// ============================================================================
// DATABASE CONNECTION CONFIGURATION (PDO with Prepared Statements)
// ============================================================================
date_default_timezone_set('Asia/Manila');

$host     = '127.0.0.1';
$dbname   = 'purok_events_db';
$username = 'root';
$password = '';
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("<div style='font-family:sans-serif;padding:2rem;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:12px;max-width:600px;margin:3rem auto;'>
            <h2 style='margin-top:0;'>Database Connection Failed</h2>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <p style='font-size:0.9rem;margin-bottom:0;'>Ensure XAMPP MySQL is running and <strong>sql/purok_events_db.sql</strong> has been imported in phpMyAdmin.</p>
         </div>");
}
