<?php
session_start();

$error = "";
$success = "";

require_once "includes/db_config.php";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confpassword = trim($_POST['confpassword']);

    if ($name === "" || $email === "" || $password === "" || $confpassword === "") {
        $error = "All fields are required.";
    } else {
        if ($password !== $confpassword) {
            $error = "Passwords do not match.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(?)");
        $check->execute([$email]);

        if ($check->fetchColumn() > 0) {
            $error = "Email already registered.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (id, name, email, password, role) VALUES (?, ?, ?, ?, 'user')");
            $stmt->execute([time(), $name, $email, $password_hash]);

            $success = "Registration successful! You may now login.";
        }
    }
}}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ff8800, #f6b53b);
            min-height: 100vh;
            background-image: url("res/bg.png");
            background-size: cover;
        }

        .card {
            border: none;
            border-radius: 16px;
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

        <div class="col-md-7">

            <div class="card shadow-lg">

                <div class="row g-0">

                    <!-- Left side -->
                    <div class="col-md-5 d-none d-md-flex text-white p-4 flex-column justify-content-center" style="border-radius:10px 0px 0px 10px;background: #F56827;">
                        <h2>Join Us</h2>
                        <p class="opacity-75">
                            Create an account to report community issues and track progress in real time.
                        </p>
                    </div>

                    <!-- Right side -->
                    <div class="col-md-7">

                        <div class="card-body p-4">

                            <h3 class="mb-1">Create Account</h3>
                            <p class="text-muted mb-4">Fill in your details below</p>

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($error) ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($success)): ?>
                                <div class="alert alert-success">
                                    <?= htmlspecialchars($success) ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">

                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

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

                                    <label class="form-label">Confirm Password</label>

                                    <div class="input-group">
                                        <input type="password" name="confpassword" id="confpassword" class="form-control" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                            👁
                                        </button>
                                    </div>

                                    <small class="text-muted">Use at least 6 characters</small>
                                </div>

                                <button type="submit" name="register" class="btn w-100" style="background: #F56827;color:white;">
                                    Register
                                </button>

                            </form>

                            <hr>

                            <div class="text-center">
                                <small class="text-muted">Already have an account?</small><br>
                                <a href="login.php" class="btn btn-sm mt-2" style="border: 1px #F56827 solid;color:#F56827;">
                                    Login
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