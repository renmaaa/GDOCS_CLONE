<?php
session_start();
require_once 'core/models.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['id'];
$userRole = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $userRole === 'admin' ? 'User Management' : 'My Documents' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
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
    <div class="Home">
        <a href="index.php" class="btn btn-outline-light">Home</a>
    </div>
    <div class="ml-auto">
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>
<?php

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['id'];
$userRole = $_SESSION['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_document'])) {
    // Handling document creation
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    // Validate inputs
    if (!empty($title) && !empty($content)) {
        // Insert the new document into the database
        $docId = createDocument($userId, $title, $content);

        if ($docId) {
            // After creating the document, you can redirect to the page to show the document or stay on the same page
            header('Location: index.php');  // This will reload the page and show the new document in "My Documents"
            exit();
        } else {
            $error = "Error creating document.";
        }
    } else {
        $error = "Title and content are required.";
    }
}

// Get the user's documents (created and shared)
$createdDocs = getUserCreatedDocuments($userId);
$sharedDocs = getUserSharedDocuments($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Documents</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <!-- Other CSS styles go here -->
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">My Documents</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Create Document Form -->
        <div class="card p-4 shadow-sm mb-5">
            <h4 class="section-title">Create New Document</h4>
            <form action="" method="POST">
                <input type="hidden" name="create_document" value="1" />
                <div class="form-group">
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        placeholder="Document Title"
                        required
                        autofocus
                    />
                </div>
                <div class="form-group">
                    <textarea
                        name="content"
                        rows="4"
                        class="form-control"
                        placeholder="Initial Content"
                    ></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Create</button>
            </form>
        </div>

        <!-- Created Documents -->
        <h4 class="section-title">Your Documents</h4>
        <table class="table table-bordered table-hover shadow-sm">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($createdDocs as $doc): ?>
                    <tr>
                        <td><?= htmlspecialchars($doc['title']) ?></td>
                        <td><?= $doc['created_at'] ?></td>
                        <td>
                            <a href="documents/view.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-success">Edit</a>
                            <a href="documents/share.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-info">Share</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Shared Documents -->
        <h4 class="section-title">Shared With You</h4>
        <table class="table table-bordered table-hover shadow-sm">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Owner</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sharedDocs as $doc): ?>
                    <tr>
                        <td><?= htmlspecialchars($doc['title']) ?></td>
                        <td><?= htmlspecialchars($doc['owner_username']) ?></td>
                        <td>
                            <a href="documents/view.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-secondary">Access</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>