<?php
require 'config.php';
require 'functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf'] ?? '';

    if (!check_csrf($token)) {
        $errors[] = "Invalid request.";
    }
    if (!$username || !$password) {
        $errors[] = "All fields are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Invalid username or password.";
        }
    }
}

require 'header.php';
?>
<h2>Login</h2>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-danger"><?php echo e($err); ?></div>
<?php endforeach; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
    <div class="mb-3">
        <input name="username" class="form-control" placeholder="Username or Email">
    </div>
    <div class="mb-3">
        <input name="password" type="password" class="form-control" placeholder="Password">
    </div>
    <button class="btn btn-primary">Login</button>
</form>
<?php require 'footer.php'; ?>
