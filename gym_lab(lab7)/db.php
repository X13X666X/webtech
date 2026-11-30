<?php
if (!class_exists('mysqli')) {
    http_response_code(500);
    exit('Помилка: у PHP не увімкнено розширення mysqli.');
}

$host = 'localhost';

$user = 'root';

$password = '';

$database = 'gym_database';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    
 http_response_code(500);
    
 exit('Помилка підключення до БД: ' . htmlspecialchars($conn->connect_error));
}

$conn->set_charset('utf8mb4');

