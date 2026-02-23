<?php
require '../config/db.php';
require '../includes/functions.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// Postni bazadan olish va tekshirish (faqat o'z postini tahrirlashi mumkin)
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$post = $stmt->fetch();

if (!$post) {
    die("Post topilmadi yoki ruxsat yo'q.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        $stmt->execute([$title, $content, $id]);
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <title>Tahrirlash</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h3>Postni Tahrirlash</h3>
<form method="POST">
    <div class="mb-3">
        <label>Sarlavha</label>
        <input type="text" name="title" class="form-control" value="<?= escape($post['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Matn</label>
        <textarea name="content" class="form-control" rows="5" required><?= escape($post['content']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Yangilash</button>
    <a href="dashboard.php" class="btn btn-secondary">Bekor qilish</a>
</form>
</body>
</html>