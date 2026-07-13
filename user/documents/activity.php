<?php
session_start();
require_once '../core/models.php';

$docId = $_GET['id'];
$userId = $_SESSION['id'];

$doc = getDocumentById($docId);

if (!$doc || ($doc['author_id'] != $userId && !isDocumentSharedWithUser($docId, $userId))) {
    die('Access denied.');
}

$logs = getActivityLogs($docId);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Activity Log - <?= htmlspecialchars($doc['title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h3>Activity Log: <?= htmlspecialchars($doc['title']) ?></h3>
    <table class="table table-bordered mt-4">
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
</body>
</html>
