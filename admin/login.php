<?php
session_start();
require 'core/dbConfig.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM Users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        if ($user['is_suspended']) {
            $_SESSION['message'] = "Your account has been suspended.";
            $_SESSION['status'] = "error";
        } else {
            $_SESSION['id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header('Location: index.php');
            exit();
        }
    } else {
        $_SESSION['message'] = "Invalid username or password.";
        $_SESSION['status'] = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f7f7f7;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
        }
    </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #008080;">
	  <a class="navbar-brand" href="#">
        <img src="core/logo.jpg" alt="Logo" style="height: 40px; margin-right: 10px;">
        G-Docs Clone
      </a>
	</nav>
    <div class="container login-container">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title text-center">User Login</h3>
                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['status'] === 'success' ? 'success' : 'danger' ?> mt-3">
                        <?= htmlspecialchars($_SESSION['message']); ?>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['status']); ?>
                <?php endif; ?>

                <div class="text-center mt-3">
                    <small>Don't have an account? <a href="register.php">Register here</a></small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
