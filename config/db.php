<?php
// config/db.php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // ← change to your MySQL user
define('DB_PASS', '');        // ← change to your MySQL password
define('DB_NAME', 'edufeedback');

function getDB(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('<p style="color:red;font-family:sans-serif;padding:20px">Database error: ' . htmlspecialchars($conn->connect_error) . '</p>');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function stars(int $n, int $max = 5): string {
    return str_repeat('★', $n) . str_repeat('☆', $max - $n);
}
?>
