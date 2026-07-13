<?php
session_start();
require 'models.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $currentUser = getUserById($_SESSION['id']);

    if ($currentUser['role'] !== 'admin') {
        header('Location: ../index.php');
        exit();
    }

    if ($_POST['action'] === 'toggle_suspend') {
        $targetId = (int) $_POST['user_id'];
        $targetUser = getUserById($targetId);

        if ($targetUser && $targetId !== $currentUser['id']) {
            $suspend = isset($_POST['suspend']) ? 1 : 0;
            updateUserSuspension($targetId, $suspend);
        }
    }

    header('Location: ../index.php?status=success');
    exit();
}
