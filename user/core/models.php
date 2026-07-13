<?php
require_once 'dbConfig.php';

// Get a single user
function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Create a document
function createDocument($userId, $title, $content) {
    global $pdo;

    // Prepare the SQL statement to insert a new document
    $stmt = $pdo->prepare("INSERT INTO Documents (title, content, author_id) VALUES (:title, :content, :author_id)");
    $stmt->execute([
        'title' => $title,
        'content' => $content,
        'author_id' => $userId
    ]);

    // Return the ID of the newly inserted document
    return $pdo->lastInsertId();
}


// Update document content
function updateDocumentContent($docId, $content) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE Documents SET content = :content WHERE id = :id");
    $stmt->execute(['content' => $content, 'id' => $docId]);
}

// Get documents created by user
function getUserCreatedDocuments($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Documents WHERE author_id = :user_id ORDER BY created_at DESC");
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Get documents shared with user
function getUserSharedDocuments($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT d.*, u.username AS owner_username
        FROM DocumentAccess da
        JOIN Documents d ON da.document_id = d.id
        JOIN Users u ON d.author_id = u.id
        WHERE da.user_id = :id
        ORDER BY d.created_at DESC
    ");
    $stmt->execute(['id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get document by ID
function getDocumentById($docId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Documents WHERE id = ?");
    $stmt->execute([$docId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Grant access (no can_edit)
function grantDocumentAccess($docId, $userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT IGNORE INTO DocumentAccess (document_id, user_id)
        VALUES (:doc_id, :user_id)
    ");
    $stmt->execute([
        'doc_id' => $docId,
        'user_id' => $userId
    ]);
}

// Activity log
function logActivity($documentId, $userId, $action) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO ActivityLogs (document_id, user_id, action) VALUES (?, ?, ?)");
    $stmt->execute([$documentId, $userId, $action]);
}

// Get document activity logs
function getActivityLogs($docId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT al.*, u.username
        FROM ActivityLogs al
        JOIN Users u ON al.user_id = u.id
        WHERE al.document_id = ?
        ORDER BY al.timestamp DESC
    ");
    $stmt->execute([$docId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Messaging
function sendMessage($userId, $docId, $msg) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO Messages (document_id, sender_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$docId, $userId, $msg]);
}

function getMessages($docId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT m.*, u.username
        FROM Messages m
        JOIN Users u ON m.sender_id = u.id
        WHERE m.document_id = ?
        ORDER BY m.created_at ASC
    ");
    $stmt->execute([$docId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function isDocumentSharedWithUser($docId, $userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT 1 FROM DocumentAccess WHERE document_id = ? AND user_id = ?");
    $stmt->execute([$docId, $userId]);
    return $stmt->fetchColumn();
}
