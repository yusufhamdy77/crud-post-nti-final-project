<?php
require 'config.php';
require 'functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $token = $_POST['csrf'] ?? '';

    if (!check_csrf($token)) {
        $errors[] = "Invalid request.";
    }
    if (!$title || !$content) {
        $errors[] = "Title and content are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO posts (title, content, user_id, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$title, $content, $_SESSION['user']['id']]);
        header('Location: index.php');
        exit;
    }
}

require 'header.php';
?>
<h2>Create Post</h2>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-danger"><?php echo e($err); ?></div>
<?php endforeach; ?>

<form method="post">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">

    <div class="mb-3">
        <input
            name="title"
            class="form-control"
            placeholder="Post Title"
            value="<?php echo e($_POST['title'] ?? ''); ?>"
        >
    </div>

    <div class="mb-3">
        <textarea
            name="content"
            class="form-control"
            rows="5"
            placeholder="Post Content"
        ><?php echo e($_POST['content'] ?? ''); ?></textarea>
    </div>

    <button class="btn btn-success">Publish</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require 'footer.php'; ?>

