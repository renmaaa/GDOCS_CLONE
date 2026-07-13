<?php
session_start();
require_once '../core/models.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $docId = $_POST['doc_id'];
    $content = $_POST['content'];
    $userId = $_SESSION['id'];

    $doc = getDocumentById($docId);

    if ($doc && ($doc['author_id'] == $userId || isDocumentSharedWithUser($docId, $userId))) {
        updateDocumentContent($docId, $content);
        logActivity($docId, $userId, "Updated content");
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
    }
}
