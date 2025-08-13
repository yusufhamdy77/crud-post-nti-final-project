<?php
require 'config.php';
require 'functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf'] ?? '';

    if (!check_csrf($token)) {
        $errors[] = "Invalid request.";
    }
    if (!$username || !$email || !$password) {
        $errors[] = "All fields are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = "Username or email already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}

require 'header.php';
?>
<h2>Register</h2>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-danger"><?php echo e($err); ?></div>
<?php endforeach; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
    <div class="mb-3">
        <input name="username" class="form-control" placeholder="Username">
    </div>
    <div class="mb-3">
        <input name="email" class="form-control" placeholder="Email">
    </div>
    <div class="mb-3">
        <input name="password" type="password" class="form-control" placeholder="Password">
    </div>
    <button class="btn btn-primary">Register</button>
</form>
<?php require 'footer.php'; ?>
