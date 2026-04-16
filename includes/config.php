<?php

/**
 * GymTracker Configuration File
 */

// 1. Secure Session Initialization
if (session_status() === PHP_SESSION_NONE) {
    // Only set these if headers haven't been sent yet
    ini_set('session.cookie_httponly', 1); // Protects against XSS
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// 2. Constants
define('BASE_URL', 'http://localhost/gym-tracker/');

// 3. Database Credentials
// Using 127.0.0.1 is often more stable than 'localhost' on Windows/XAMPP
$host     = '127.0.0.1';
$dbname   = 'gym_tracker';
$db_user  = 'root';
$db_pass  = '';
$charset  = 'utf8mb4';

// 4. PDO Connection
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // If the connection fails, show a clean message
    // In a real production app, you would log this to a file instead of echoing it
    error_log($e->getMessage());
    die("<div style='font-family:sans-serif; text-align:center; padding-top:50px;'>
            <h2>System Maintenance</h2>
            <p>We are having trouble connecting to the database. Please ensure XAMPP MySQL is started.</p>
         </div>");
}
