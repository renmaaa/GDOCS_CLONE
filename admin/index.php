<?php
session_start();
require 'core/models.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$currentUser = getUserById($_SESSION['id']);
if ($currentUser['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$users = getAllUsers();
$documents = getAllDocumentsWithAuthor();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .navbar {
            background-color: #008080;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark p-3">
    <a class="navbar-brand" href="#">
        <img src="core/logo.jpg" alt="Logo" /> G-Docs Clone
    </a>
    <div class="ml-auto">
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h1>User Management</h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success">User status updated.</div>
    <?php endif; ?>

    <table class="table table-bordered mt-4">
        <thead class="thead-dark">
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td>
                    <?= $user['is_suspended'] ? '<span class="badge badge-danger">Suspended</span>' : '<span class="badge badge-success">Active</span>' ?>
                </td>
                <td>
                    <?php if ($user['id'] !== $currentUser['id']): ?>
                        <form action="core/handleForms.php" method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <input type="hidden" name="action" value="toggle_suspend">
                            <input type="checkbox" name="suspend"
                                   onchange="this.form.submit()"
                                <?= $user['is_suspended'] ? 'checked' : '' ?>> Suspend
                        </form>
                    <?php else: ?>
                        <span class="text-muted">Cannot suspend self</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <hr class="my-5" />

    <h2>All Documents</h2>
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($documents as $doc): ?>
            <tr>
                <td><?= htmlspecialchars($doc['title']) ?></td>
                <td><?= htmlspecialchars($doc['author_username']) ?></td>
                <td><?= htmlspecialchars($doc['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
