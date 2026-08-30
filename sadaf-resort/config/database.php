<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'sadaf_resort';
$charset = 'utf8mb4';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset($charset);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database connection failed. Please try again later.');
}

return $conn;
