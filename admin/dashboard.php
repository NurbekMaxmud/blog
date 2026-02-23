<?php

// Admin fayllar admin/ papkasida joylashgani uchun, config yoki includes ga
// murojaat qilishda ../ (bir papka yuqoriga) belgisini ishlatamiz.

require '../config/db.php';
require '../includes/functions.php';

session_start();

// Faqat tizimga kirganlar uchun ruxsat
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Userning o'z postlarini olish
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$posts = $stmt->fetchAll();
?>

<!-- Header HTML qismi (admin uchun alohida include qilsa ham bo'ladi, lekin soddalik uchun shu yerda yozamiz) -->
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Saytga qaytish</a>
        <span class="navbar-text">Salom, <?= escape($_SESSION['username']) ?></span>
        <a href="../logout.php" class="btn btn-danger btn-sm">Chiqish</a>
    </div>
</nav>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Mening Postlarim</h2>
        <a href="create_post.php" class="btn btn-primary">+ Yangi Post</a>
    </div>

    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Sarlavha</th>
            <th>Sana</th>
            <th>Amallar</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($posts as $post): ?>
            <tr>
                <td><?= $post['id'] ?></td>
                <td><?= escape($post['title']) ?></td>
                <td><?= date('d.m.Y', strtotime($post['created_at'])) ?></td>
                <td>
                    <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-warning btn-sm">Tahrirlash</a>
                    <a href="delete_post.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Rostdan ham o\'chirmoqchimisiz?')">O'chirish</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>