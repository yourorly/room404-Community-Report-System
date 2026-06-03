<?php
session_start();

if(isset($_SESSION['user']) && isset($_SESSION['user']['role'])){

    if($_SESSION['user']['role'] == 'admin'){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: user/dashboard.php");
    }

    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Community Reporting System</title>

    <link href="Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background-image: url("res/bg.png");
            background-size: cover;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 18px;
            padding: 50px;
            text-align: center;
            max-width: 650px;
        }

        .btn-custom {
            border-radius: 10px;
            padding: 10px 25px;
        }

        .title {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .subtitle {
            opacity: 0.85;
        }
    </style>
</head>

<body>

<div class="hero-card shadow-lg">

    <h1 class="title mb-3">
        <span class="badge bg-dark">Alert <span style="color: #F56827;">Point</span></span><br>Community Reporting System
    </h1>

    <p class="subtitle mb-4">
        Report issues in your area, track progress, and help improve your community together.
    </p>

    <div class="d-flex justify-content-center gap-3">

        <a href="login.php" class="btn btn-light btn-custom fw-semibold">
            Login
        </a>

        <a href="register.php" class="btn btn-outline-light btn-custom">
            Register
        </a>

    </div>

</div>

</body>
</html>