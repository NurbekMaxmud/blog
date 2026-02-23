<?php session_start(); ?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional PHP Blog</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/index.php">MyBlog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/index.php">Bosh sahifa</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/dashboard.php">Admin Panel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger text-white btn-sm ms-2" href="/logout.php">Chiqish</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/login.php">Kirish</a></li>
                    <li class="nav-item"><a class="nav-link" href="/register.php">Ro'yxatdan o'tish</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container">