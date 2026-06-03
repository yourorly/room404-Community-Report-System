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

// Delete all uploaded report images first
$images = $pdo->query("SELECT image FROM reports WHERE image != ''")->fetchAll(PDO::FETCH_COLUMN);
foreach ($images as $img) {
    $path = "../uploads/" . $img;
    if (file_exists($path)) {
        unlink($path);
    }
}

$pdo->exec("DELETE FROM reports");

header("Location: super_dashboard.php?success=All reports have been cleared.");
exit();
