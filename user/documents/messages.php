<?php
session_start();
require_once '../core/models.php';

$docId = $_GET['id'];
$userId = $_SESSION['id'];

$doc = getDocumentById($docId);

// Access control
if (!$doc || ($doc['author_id'] != $userId && !isDocumentSharedWithUser($docId, $userId))) {
    die('Access denied.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    sendMessage($userId, $docId, $_POST['message']);
    logActivity($docId, $userId, "Sent message");
    header("Location: messages.php?id=$docId");
    exit();
}

$messages = getMessages($docId);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Messages - <?= htmlspecialchars($doc['title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .navbar {
            background-color: #008080;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .container {
            margin-top: 50px;
        }
        #docContent {
            min-height: 300px;
        }
        .message-box {
            max-height: 200px;
            overflow-y: scroll;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark p-3">
        <a class="navbar-brand" href="#">
            <img src="../core/logo.jpg" alt="Logo" /> G-Docs Clone
        </a>
        <div class="Home">
            <a href="index.php" class="btn btn-outline-light">Home</a>
        </div>
        <div class="ml-auto">
            <a href="../user/logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    <div class="p-4">
    <h3>Chat: <?= htmlspecialchars($doc['title']) ?></h3>
    <form method="POST">
        <div class="form-group">
            <textarea name="message" class="form-control" placeholder="Type a message..." required></textarea>
        </div>
        <button class="btn btn-primary">Send</button>
    </form>

    <hr>
    <?php foreach ($messages as $msg): ?>
        <div><strong><?= htmlspecialchars($msg['username']) ?>:</strong> <?= htmlspecialchars($msg['message']) ?></div>
    <?php endforeach; ?>
    </div>
</body>
</html>
