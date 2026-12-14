<?php
// ===== KET NOI MYSQL (chay duoc tren PHP 5.6 va PHP 8) =====
// Trong Docker: lay thong tin tu bien moi truong (docker-compose.yml)
// Tren hosting: sua gia tri mac dinh ben phai cho dung voi database cua hosting
$DB_HOST = getenv('DB_HOST') ? getenv('DB_HOST') : 'localhost';
$DB_PORT = getenv('DB_PORT') ? getenv('DB_PORT') : '3306';
$DB_NAME = getenv('DB_NAME') ? getenv('DB_NAME') : 'bookstore';
$DB_USER = getenv('DB_USER') ? getenv('DB_USER') : 'bookuser';
$DB_PASS = getenv('DB_PASS') ? getenv('DB_PASS') : 'book123';

mysqli_report(MYSQLI_REPORT_OFF);   // tat exception de tu kiem tra loi (PHP 8 mac dinh nem exception)
$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, (int)$DB_PORT);

$db_error = '';
if ($conn->connect_errno) {
    $db_error = 'Không kết nối được MySQL: ' . $conn->connect_error;
    $conn = null;                   // index.php se dung du lieu mau
} else {
    $conn->set_charset('utf8');     // hien thi tieng Viet
}
