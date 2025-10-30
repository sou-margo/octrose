<?php
session_start();
require 'config.php';

// require login
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Basic POST checks
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_dashboard.php');
    exit;
}

// CSRF
$token = $_POST['csrf'] ?? '';
if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    $_SESSION['flash'] = 'CSRF token mismatch. Try again.';
    header('Location: admin_dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$action = $_POST['action'] ?? 'reject';

if ($id <= 0) {
    $_SESSION['flash'] = 'Invalid story ID.';
    header('Location: admin_dashboard.php');
    exit;
}

if ($action === 'restore') {
    $stmt = $pdo->prepare("UPDATE stories SET status = 'pending' WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $_SESSION['flash'] = 'Story restored to pending.';
} else {
    $stmt = $pdo->prepare("UPDATE stories SET status = 'rejected' WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $_SESSION['flash'] = 'Story rejected.';
}

header('Location: admin_dashboard.php');
exit;
