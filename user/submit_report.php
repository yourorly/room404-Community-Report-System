<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db_config.php";

if(isset($_POST['submit'])){

    $imageName = "";
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        if(!in_array($_FILES['image']['type'], $allowedTypes)){
            $error = "Only JPG, PNG, GIF, and WEBP images are allowed.";
        } elseif($_FILES['image']['size'] > $maxSize){
            $error = "Image must be less than 5MB.";
        } else {
            $uploadDir = __DIR__ . "/../uploads/";
            if(!is_dir($uploadDir)){
                mkdir($uploadDir, 0755, true);
            }

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = time() . "_" . bin2hex(random_bytes(8)) . "." . $ext;

            if(!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)){
                $error = "Failed to upload image. Please try again.";
                $imageName = "";
            }
        }
    }

    if(!isset($error)){
        $stmt = $pdo->prepare("INSERT INTO reports (id, user_name, category, title, description, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
        $stmt->execute([
            time(),
            $_SESSION['user']['name'],
            $_POST['category'],
            $_POST['title'],
            $_POST['description'],
            $imageName
        ]);

        $success = "Report submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Report</title>

    <link href="../Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .header {
            background: linear-gradient(135deg, #ff8800, #f6b53b);
            color: white;
            padding: 20px;
            border-radius: 12px;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .form-control, .form-select {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div class="header shadow-sm w-100">
            <h3 class="mb-0">Submit Community Report</h3>
            <small>Report issues in your area quickly and easily</small>
        </div>

    </div>

    <div class="text-end mb-3">
        <a href="dashboard.php" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <?php if(isset($success)): ?>
                        <div class="alert alert-success">
                            <strong>✔</strong> <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger">
                            <strong>✖</strong> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Problem Category</label>
                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <option>Road Damage</option>
                                <option>Garbage</option>
                                <option>Flooding</option>
                                <option>Street Light</option>
                                <option>Water Supply</option>
                                <option>Public Safety</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Problem Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter short title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="5" placeholder="Location and Describe the issue in detail..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Evidence Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Upload a clear photo of the issue</small>
                        </div>

                        <button name="submit" class="btn btn-primary w-100">
                            Submit Report
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>