<?php
session_start();

if (isset($_SESSION['user']) && isset($_SESSION['user']['role'])) {

    if ($_SESSION['user']['role'] === 'super_admin') {
        header("Location: admin/super_dashboard.php");
    } elseif ($_SESSION['user']['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }

    exit();
}

require_once "includes/db_config.php";

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;

        if ($user['role'] === "super_admin") {
            header("Location: admin/super_dashboard.php");
        } elseif ($user['role'] === "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }

        exit();
    }

    $error = "Invalid email or password.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #3b82f6);
            min-height: 100vh;
            background-image: url("res/bg.png");
            background-size: cover;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .brand-side {
            background: rgba(13,110,253,0.1);
            color: #F56827;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-8">

            <div class="card shadow-lg login-card">

                <div class="row g-0">

                    <!-- Left branding -->
                    <div class="col-md-5 d-none d-md-flex brand-side">
                        <h2 class="fw-bold">Community Reporting System</h2>
                        <p class="text-muted">
                            Report issues, track progress, and improve your community together.
                        </p>
                    </div>

                    <!-- Right form -->
                    <div class="col-md-7">

                        <div class="card-body p-5">

                            <h3 class="mb-1">Welcome Back</h3>
                            <p class="text-muted mb-4">Login to continue</p>

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($error) ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>

                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                            👁
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" name="login" class="btn w-100" style="background: #F56827;color:white;">
                                    Login
                                </button>

                            </form>

                            <hr>

                            <div class="text-center">
                                <small class="text-muted">Don't have an account?</small><br>
                                <a href="register.php" class="btn btn-sm mt-2" style="border:1px solid #F56827;color: #F56827;">
                                    Register
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>

</body>
</html>