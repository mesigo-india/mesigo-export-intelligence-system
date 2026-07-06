<?php
/**
 * MESIGO EXPORT INTELLIGENCE SYSTEM
 * config.php
 */

session_start();

date_default_timezone_set('Asia/Kolkata');

// ===============================
// DATABASE SETTINGS
// ===============================

define('DB_HOST', 'localhost');
define('DB_NAME', 'u638577337_mesigo1');
define('DB_USER', 'u638577337_mesigo1');
define('DB_PASS', 'Abson@3094');

// ===============================
// PDO CONNECTION
// ===============================

try {

    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    die("
    <div style='font-family:Arial;
                background:#f8d7da;
                color:#721c24;
                padding:25px;
                margin:30px;
                border-radius:8px;
                border:1px solid #f5c6cb;'>

        <h2>Database Connection Failed</h2>

        <strong>Error:</strong><br>

        ".$e->getMessage()."

    </div>");
}

// ===============================
// WEBSITE SETTINGS
// ===============================

define('SITE_NAME', 'MESIGO EXPORT INTELLIGENCE');

define('SITE_URL', 'https://mesigo.com/dashboard');

// ===============================
// LOGIN CHECK FUNCTION
// ===============================

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// ===============================
// REDIRECT FUNCTION
// ===============================

function redirect($url)
{
    header("Location: ".$url);
    exit;
}

// ===============================
// SAFE OUTPUT FUNCTION
// ===============================

function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

?>