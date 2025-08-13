<?php
require_once 'config.php';
require_once 'functions.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>MyBlog</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
        background-color: #0b1e3d; /* كحلي */
        color: #f4f4f4;
    }
    .navbar {
        background: linear-gradient(90deg, #142850, #1e3a5f) !important;
    }
    .navbar-brand {
        color: #ffcc00 !important;
        font-weight: bold;
    }
    .navbar a {
        color: #f4f4f4 !important;
    }
    .navbar a:hover {
        color: #ffcc00 !important;
    }
    .card {
        background: linear-gradient(145deg, #1e3a5f, #2d4b7c);
        border: none;
        color: #fff;
    }
    .btn-success {
        background: linear-gradient(145deg, #28a745, #218838);
        border: none;
    }
    .btn-warning {
        background: linear-gradient(145deg, #ffc107, #d39e00);
        border: none;
        color: #000;
    }
    .btn-danger {
        background: linear-gradient(145deg, #dc3545, #a71d2a);
        border: none;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">MyBlog</a>
    <div class="ms-auto">
      <?php if(is_logged_in()): ?>
        <span class="me-2">Hi, <?php echo e(current_user()['username']); ?></span>
        <a class="btn btn-sm btn-outline-secondary" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-sm btn-outline-primary" href="login.php">Login</a>
        <a class="btn btn-sm btn-primary ms-2" href="register.php">Register</a>
      <?php endif; ?>

