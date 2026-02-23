<?php
require 'config/db.php';
require 'includes/functions.php';
require 'includes/header.php';

// Postlarni olish (muallif ismi bilan JOIN qilib)
$sql = "SELECT posts.*, users.username FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC";
$stmt = $pdo->query($sql);
$posts = $stmt->fetchAll();
?>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="text-center mb-4">Blog Postlar</h1>

            <?php if(count($posts) > 0): ?>
                <?php foreach($posts as $post): ?>
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <h2 class="card-title"><?= escape($post['title']) ?></h2>
                            <p class="text-muted small">
                                Muallif: <?= escape($post['username']) ?> |
                                Sana: <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
                            </p>
                            <p class="card-text">
                                <?= substr(escape($post['content']), 0, 150) ?>...
                            </p>
                            <a href="show.php?id=<?= $post['id'] ?>" class="btn btn-primary">Batafsil o'qish</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Hozircha postlar mavjud emas.</p>
            <?php endif; ?>
        </div>
    </div>

<?php require 'includes/footer.php'; ?>