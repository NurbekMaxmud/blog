<?php
require 'config/db.php';
require 'includes/functions.php';
require 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Postni olish
$stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<div class='alert alert-warning'>Post topilmadi.</div>";
    require 'includes/footer.php';
    exit;
}

// Komment qoldirish logikasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment_body'])) {
    $comment_name = isset($_SESSION['username']) ? $_SESSION['username'] : trim($_POST['guest_name']);
    $comment_body = trim($_POST['comment_body']);

    if (!empty($comment_name) && !empty($comment_body)) {
        $c_stmt = $pdo->prepare("INSERT INTO comments (post_id, username, comment) VALUES (?, ?, ?)");
        $c_stmt->execute([$id, $comment_name, $comment_body]);
        // Qayta yuborishni oldini olish uchun redirect
        header("Location: show.php?id=$id");
        exit;
    }
}

// Kommentlarni olish
$c_stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? ORDER BY created_at DESC");
$c_stmt->execute([$id]);
$comments = $c_stmt->fetchAll();
?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Post Content -->
            <article class="blog-post">
                <h1 class="blog-post-title mb-3"><?= escape($post['title']) ?></h1>
                <p class="blog-post-meta text-muted">
                    <?= date('F j, Y', strtotime($post['created_at'])) ?> muallif: <a href="#"><?= escape($post['username']) ?></a>
                </p>
                <hr>
                <p class="lead"><?= nl2br(escape($post['content'])) ?></p>
            </article>

            <hr class="my-5">

            <!-- Comments Section -->
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">Kommentlar (<?= count($comments) ?>)</h5>

                    <!-- Comment Form -->
                    <form method="POST" class="mb-4">
                        <?php if(!isset($_SESSION['user_id'])): ?>
                            <div class="mb-3">
                                <input type="text" name="guest_name" class="form-control" placeholder="Ismingiz" required>
                            </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <textarea name="comment_body" class="form-control" rows="3" placeholder="Fikringizni yozing..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Yuborish</button>
                    </form>

                    <!-- Comments List -->
                    <?php foreach($comments as $comment): ?>
                        <div class="d-flex mb-3 border-bottom pb-2">
                            <div class="flex-shrink-0">
                                <img class="rounded-circle" src="https://ui-avatars.com/api/?name=<?= urlencode($comment['username']) ?>&background=random" alt="..." width="50">
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold"><?= escape($comment['username']) ?></div>
                                <span class="text-muted small"><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?></span>
                                <div><?= escape($comment['comment']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

<?php require 'includes/footer.php'; ?>