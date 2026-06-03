<?php
session_start();

if (
    !isset($_SESSION['user']) ||
    !isset($_SESSION['user']['role']) ||
    $_SESSION['user']['role'] !== 'admin'
) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db_config.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("UPDATE reports SET status = 'Resolved', resolved_at = NOW() WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit();
?>