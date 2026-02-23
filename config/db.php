<?php

$host = 'localhost';
$db_name = 'blog_db';
$username = 'root'; // O'zingizning DB loginingiz (odatda root)
$password = 'root';     // O'zingizning DB parolingiz (bo'sh bo'lishi mumkin)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);

    // Xatolarni ko'rsatish rejimini yoqamiz
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Assotsiativ massiv qaytarishni sozlaymiz
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Bazaga ulanishda xatolik: " . $e->getMessage());
}

?>