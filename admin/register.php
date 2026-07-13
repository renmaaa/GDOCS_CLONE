<?php
session_start();
require 'core/dbConfig.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = 'admin'; // default role

    if ($username === '' || $password === '') {
        $message = "All fields are required.";
        $status = "error";
    } else {
        $stmt = $pdo->prepare('SELECT id FROM Users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $message = "Username already taken. Please choose another.";
            $status = "error";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $insertStmt = $pdo->prepare('INSERT INTO Users (username, first_name, last_name, password, role) VALUES (?, ?, ?, ?, ?)');

            if ($insertStmt->execute([$username, $first_name, $last_name, $hashedPassword, $role])) {
                $_SESSION['message'] = "Registration successful! Please log in.";
                $_SESSION['status'] = "success";
                header('Location: login.php');
                exit;
            } else {
                $message = "Registration failed. Please try again.";
                $status = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f7f7f7;
        }
        .register-container {
            max-width: 500px;
            margin: 50px auto;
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
    <div class="container register-container">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title text-center">Create an Account</h3>
                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" class="form-control" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" class="form-control" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Register</button>
                </form>

                <?php if ($message): ?>
                    <div class="alert alert-<?= $status === 'success' ? 'success' : 'danger' ?> mt-3">
                        <?= htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-3">
                    <small>Already have an account? <a href="login.php">Login here</a></small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
