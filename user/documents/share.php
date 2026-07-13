<?php
session_start();
require_once '../core/models.php';

if (!isset($_GET['id']) || !isset($_SESSION['id'])) {
    die('Document ID or session not set.');
}

$docId = $_GET['id'];
$userId = $_SESSION['id'];

// Fetch document details
$doc = getDocumentById($docId);

// Ensure the document exists and the user has access to it
if (!$doc || !hasDocumentAccess($userId, $docId)) {
    die('You do not have permission to share this document.');
}


// Check if the user has access to the document
function hasDocumentAccess($userId, $docId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM DocumentAccess WHERE document_id = :doc_id AND user_id = :user_id");
    $stmt->execute(['doc_id' => $docId, 'user_id' => $userId]);
    return $stmt->rowCount() > 0;
}

// Function to share document with another user
function shareDocumentWithUser($docId, $userId) {
    global $pdo;

    // Ensure no duplicate access grant
    $stmt = $pdo->prepare("SELECT * FROM DocumentAccess WHERE document_id = :doc_id AND user_id = :user_id");
    $stmt->execute(['doc_id' => $docId, 'user_id' => $userId]);

    if ($stmt->rowCount() === 0) {
        $stmt = $pdo->prepare("INSERT INTO DocumentAccess (document_id, user_id) VALUES (:doc_id, :user_id)");
        $stmt->execute(['doc_id' => $docId, 'user_id' => $userId]);
        return true;
    }

    return false; // User already has access
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $sharedUserId = $_POST['user_id'];

    // Share the document with the selected user
    if (shareDocumentWithUser($docId, $sharedUserId)) {
        echo "<div class='alert alert-success'>Document shared successfully!</div>";
    } else {
        echo "<div class='alert alert-warning'>This user already has access to the document.</div>";
    }
}

// Get all users to share with
$users = getAllUsers();

// Function to get all users (excluding the current user)
function getAllUsers() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, username FROM Users WHERE id != :user_id");
    $stmt->execute(['user_id' => $_SESSION['id']]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Share Document - <?= htmlspecialchars($doc['title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark p-3" style="background-color: #008080;">
        <a class="navbar-brand" href="../index.php">
            <img src="../core/logo.jpg" alt="Logo" style="height: 40px; margin-right: 10px;" /> G-Docs Clone
        </a>
        <div class="ml-auto">
            <a href="../logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>

    <!-- Share Document Content -->
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title"><?= htmlspecialchars($doc['title']) ?></h2>
                <p><strong>Document Owner:</strong> <?= htmlspecialchars(getUserById($doc['author_id'])['username']) ?></p>

                <form action="share.php?id=<?= $docId ?>" method="POST">
                    <div class="form-group">
                        <label for="user_id">Select User to Share With</label>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Share Document</button>
                </form>

                <!-- Back to Document -->
                <a href="view.php?id=<?= $docId ?>" class="btn btn-secondary mt-3">Back to Document</a>
            </div>
        </div>
    </div>
</body>
</html>
