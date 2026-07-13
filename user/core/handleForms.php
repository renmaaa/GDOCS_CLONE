<?php
session_start();
require_once 'core/models.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $currentUser = getUserById($_SESSION['id']);

    if ($action === 'toggle_suspend' && $currentUser['role'] === 'user') {
        $targetId = (int) $_POST['user_id'];
        $suspend = isset($_POST['suspend']) ? 1 : 0;
        updateUserSuspension($targetId, $suspend);
        header('Location: index.php?status=success');
        exit();
    }

    if ($action === 'create_document') {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $authorId = $_SESSION['id'];

        createDocument($title, $content, $authorId);
        header('Location: index.php?created=1');
        exit();
    }

    if ($action === 'share_document') {
        $docId = (int) $_POST['doc_id'];
        $userId = (int) $_POST['user_id'];
        $canEdit = isset($_POST['can_edit']) ? 1 : 0;

        grantDocumentAccess($docId, $userId, $canEdit);
        logActivity($docId, $_SESSION['id'], "Shared document with user ID $userId");
        header("Location: documents/view.php?id=$docId");
        exit();
    }
}
header('Location: index.php?error=1');
exit();
