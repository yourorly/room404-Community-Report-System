<?php
session_start();

if (
    !isset($_SESSION['user']) ||
    !isset($_SESSION['user']['role']) ||
    $_SESSION['user']['role'] !== 'super_admin'
) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db_config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: super_dashboard.php");
    exit();
}

$userId = $_POST['user_id'] ?? '';
$newRole = $_POST['new_role'] ?? '';

if (!in_array($newRole, ['user', 'admin'])) {
    header("Location: super_dashboard.php?error=Invalid role.");
    exit();
}

// Prevent changing own role
if ($userId == $_SESSION['user']['id']) {
    header("Location: super_dashboard.php?error=You cannot change your own role.");
    exit();
}

$stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
$stmt->execute([$newRole, $userId]);

header("Location: super_dashboard.php?success=User role changed to " . $newRole . ".");
exit();
