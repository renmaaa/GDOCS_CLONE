<?php
session_start();
require_once '../core/models.php';

if (!isset($_GET['id'])) {
    die('Document ID missing.');
}

$docId = $_GET['id'];
$userId = $_SESSION['id'];

$doc = getDocumentById($docId);

// Check if the user is either the owner or has access to the document
if (!$doc || ($doc['author_id'] != $userId && !isDocumentSharedWithUser($docId, $userId))) {
    die('Access denied.');
}

$messages = getMessages($docId);
$logs = getActivityLogs($docId);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    updateDocumentContent($docId, $_POST['content']);
    logActivity($docId, $userId, 'Updated document content');
    header("Location: view.php?id=$docId"); // Redirect after saving
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Document - <?= htmlspecialchars($doc['title']) ?></title>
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
    <div class="container">
        <h3>Edit Document: <?= htmlspecialchars($doc['title']) ?></h3>

        <!-- Document Editor Form -->
        <form method="POST">
            <textarea id="docContent" name="content" class="form-control" placeholder="Edit document content..."><?= htmlspecialchars($doc['content']) ?></textarea>
            <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
        </form>

        <hr>

        <!-- Activity Log -->
        <h4>Activity Log</h4>
        <table class="table table-bordered">
            <thead>
                <tr><th>User</th><th>Action</th><th>Time</th></tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= htmlspecialchars($log['username']) ?></td>
                        <td><?= htmlspecialchars($log['action']) ?></td>
                        <td><?= $log['timestamp'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Messaging System -->
        <h4>Messages</h4>
        <div class="message-box">
            <?php foreach ($messages as $msg): ?>
                <div><strong><?= htmlspecialchars($msg['username']) ?>:</strong> <?= htmlspecialchars($msg['message']) ?></div>
            <?php endforeach; ?>
        </div>

        <form method="POST" action="messages.php?id=<?= $docId ?>" class="mt-3">
            <textarea name="message" class="form-control" placeholder="Type a message..." required></textarea>
            <button type="submit" class="btn btn-primary mt-2">Send Message</button>
        </form>
    </div>

    <script>
        // Auto-save functionality (auto saves every 3 seconds)
        setInterval(() => {
            const content = document.getElementById('docContent').value;
            const docId = <?= json_encode($docId); ?>;

            // Perform AJAX auto-save
            fetch('saveDocument.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `doc_id=${docId}&content=${encodeURIComponent(content)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    console.log('Document auto-saved');
                }
            })
            .catch(err => console.error('Error saving document:', err));
        }, 100000); // 3 seconds interval
    </script>
</body>
</html>
