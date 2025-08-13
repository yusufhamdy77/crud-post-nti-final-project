<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'header.php';

// جلب كل البوستات مع بيانات صاحبها
$stmt = $pdo->query("
    SELECT posts.*, users.username 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.created_at DESC
");
$posts = $stmt->fetchAll();
?>

<h2>All Posts</h2>

<?php if (is_logged_in()): ?>
    <a href="create_post.php" class="btn btn-success mb-3">+ Create Post</a>
<?php endif; ?>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">
        No posts yet. Create your first post after you register.
    </div>
<?php else: ?>
    <?php foreach ($posts as $p): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?php echo e($p['title']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    By <?php echo e($p['username']); ?> — <?php echo e($p['created_at']); ?>
                </h6>
                <p class="card-text">
                    <?php echo e(mb_substr($p['content'], 0, 200)); ?>
                    <?php if (mb_strlen($p['content']) > 200) echo '...'; ?>
                </p>

                <?php if (is_logged_in() && $_SESSION['user']['id'] == $p['user_id']): ?>
                    <a href="edit_post.php?id=<?php echo urlencode($p['id']); ?>" 
                       class="btn btn-warning btn-sm">Edit</a>

                    <a href="delete_post.php?id=<?php echo urlencode($p['id']); ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Are you sure you want to delete this post?');">
                       Delete
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require 'footer.php'; ?>
