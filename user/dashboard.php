<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>

    <link href="../Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .hero {
            background: linear-gradient(135deg, #ff8800, #f6b53b);
            color: white;
            padding: 40px 20px;
            border-radius: 15px;
        }

        .action-card {
            transition: 0.2s ease-in-out;
            border: none;
            border-radius: 12px;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark shadow-sm" style="background: #F56827;">
    <div class="container">
        <span class="navbar-brand fw-bold">
            Community Reporting System
        </span>

        <a href="../logout.php" class="btn btn-light text-primary fw-semibold">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<div class="container mt-4">

    <!-- Hero Section -->
    <div class="hero shadow-sm mb-4">
        <h2 class="fw-bold mb-1">
            Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>
        </h2>
        <p class="mb-0">Manage your reports and stay updated with community issues.</p>
    </div>

    <!-- Action Cards -->
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card action-card shadow-sm">
                <div class="card-body text-center p-5">
                    <i class="bi bi-pencil-square display-5 text-primary"></i>
                    <h4 class="mt-3">Submit Report</h4>
                    <p class="text-muted">Report issues in your community quickly.</p>
                    <a href="submit_report.php" class="btn btn-primary px-4">
                        Go
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card action-card shadow-sm">
                <div class="card-body text-center p-5">
                    <i class="bi bi-folder2-open display-5 text-success"></i>
                    <h4 class="mt-3">My Reports</h4>
                    <p class="text-muted">View and track your submitted reports.</p>
                    <a href="my_reports.php" class="btn btn-success px-4">
                        View
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>