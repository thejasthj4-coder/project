<?php
// db.php — Database connection
// Update these credentials to match your hosting environment

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // change to your DB username
define('DB_PASS', '');            // change to your DB password
define('DB_NAME', 'bookvault');   // change to your DB name

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    // For development: show error. For production: log it.
    die('<div style="background:#1a1828;color:#c44569;font-family:Verdana;padding:24px;margin:24px;border-radius:8px;border:1px solid #c44569;">
        <strong>Database Connection Failed:</strong> ' . htmlspecialchars($conn->connect_error) . '
        <br><br>Please run <code>setup.php</code> first to create the database and tables.
    </div>');
}

$conn->set_charset('utf8mb4');
?>
