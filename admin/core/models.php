<?php
require_once 'dbConfig.php';

function isCurrentUserAdmin() {
    $currentUser = getUserById($_SESSION['id']);
    return $currentUser && $currentUser['role'] === 'admin';
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getAllUsers() {
    if (!isCurrentUserAdmin()) return false;

    global $pdo;
    $stmt = $pdo->query("SELECT * FROM Users");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateUserSuspension($id, $suspend) {
    if (!isCurrentUserAdmin()) return false;

    global $pdo;
    $stmt = $pdo->prepare("UPDATE Users SET is_suspended = :suspend WHERE id = :id");
    $stmt->execute(['suspend' => $suspend, 'id' => $id]);
}

function setUserRole($id, $role) {
    if (!isCurrentUserAdmin()) return false;

    global $pdo;
    $stmt = $pdo->prepare("UPDATE Users SET role = :role WHERE id = :id");
    $stmt->execute(['role' => $role, 'id' => $id]);
}

function grantDocumentAccess($doc_id, $user_id, $can_edit = false) {
    if (!isCurrentUserAdmin()) return false;

    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO DocumentPermissions (document_id, user_id, can_edit)
        VALUES (:doc_id, :user_id, :can_edit)
        ON DUPLICATE KEY UPDATE can_edit = :can_edit
    ");
    $stmt->execute([
        'doc_id' => $doc_id,
        'user_id' => $user_id,
        'can_edit' => $can_edit
    ]);
}
function logActivity($documentId, $userId, $action) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO ActivityLogs (document_id, user_id, action) VALUES (?, ?, ?)");
    $stmt->execute([$documentId, $userId, $action]);
}

function getAllDocumentsWithAuthor() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT d.*, u.username as author_username
        FROM Documents d
        JOIN Users u ON d.author_id = u.id
        ORDER BY d.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
