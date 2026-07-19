<?php
/**
 * ================================================================
 * config.php
 * Central database connection file for the Tour & Travels
 * Booking Management System.
 * ================================================================
 */

// ---- Database credentials (edit if your XAMPP setup differs) ----
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'MyNewPassword@123');
define('DB_NAME', 'tours');

// ---- Create connection using mysqli ----
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ---- Handle connection failure gracefully ----
if (!$conn) {
    // Stop execution and show a clean, styled error instead of a raw PHP warning
    http_response_code(500);
    die('
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Connection Error</title>
            <style>
                body{font-family:Segoe UI,Arial,sans-serif;background:#F8F9FA;display:flex;
                     align-items:center;justify-content:center;height:100vh;margin:0;}
                .box{background:#fff;padding:40px 50px;border-radius:16px;
                     box-shadow:0 10px 30px rgba(0,0,0,0.1);text-align:center;max-width:480px;}
                h2{color:#dc3545;margin-bottom:10px;}
                p{color:#555;line-height:1.6;}
                code{background:#f1f1f1;padding:2px 6px;border-radius:4px;}
            </style>
        </head>
        <body>
            <div class="box">
                <h2>⚠ Database Connection Failed</h2>
                <p>We could not connect to the <code>tours</code> database. Please make sure
                MySQL is running in XAMPP and that the database has been imported from
                <code>database.sql</code>.</p>
                <p><strong>Error:</strong> ' . htmlspecialchars(mysqli_connect_error()) . '</p>
            </div>
        </body>
        </html>
    ');
}

// ---- Force UTF-8 charset for proper text handling ----
mysqli_set_charset($conn, 'utf8mb4');
