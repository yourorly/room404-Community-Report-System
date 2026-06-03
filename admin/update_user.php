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

if (!isset($_POST['update_user'])) {
    header("Location: super_dashboard.php");
    exit();
}

$userId = $_POST['user_id'] ?? '';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $userId === '') {
    header("Location: super_dashboard.php?error=Name and email are required.");
    exit();
}

// Check if email is taken by another user
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
$stmt->execute([$email, $userId]);
if ($stmt->fetchColumn() > 0) {
    header("Location: super_dashboard.php?error=Email is already in use by another user.");
    exit();
}

if ($password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
    $stmt->execute([$name, $email, $hash, $userId]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $stmt->execute([$name, $email, $userId]);
}

header("Location: super_dashboard.php?success=User updated successfully.");
exit();
