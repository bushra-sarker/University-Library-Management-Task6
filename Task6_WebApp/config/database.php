
<?php
// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "University_Library";

try {
    // Enable MySQLi error reporting
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Create database connection
    $conn = new mysqli($host, $username, $password, $database);

    // Set character encoding
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
