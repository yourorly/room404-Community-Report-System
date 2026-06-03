<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db_config.php";

$stmt = $pdo->prepare("SELECT * FROM reports WHERE user_name = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user']['name']]);
$userReports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Reports</title>

    <link href="../Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .page-header {
            background: linear-gradient(135deg, #ff8800, #f6b53b);
            color: white;
            padding: 25px;
            border-radius: 12px;
        }

        .status-badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="page-header shadow-sm mb-4">
        <h3 class="mb-0">My Reports</h3>
        <small>Track all your submitted community reports</small>
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <?php if(count($userReports) === 0): ?>

                <div class="text-center py-5">
                    <h5 class="text-muted">No reports found</h5>
                    <p class="text-muted">You haven’t submitted any reports yet.</p>
                    <a href="submit_report.php" class="btn btn-primary">
                        Create Your First Report
                    </a>
                </div>

            <?php else: ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Date Submitted</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach($userReports as $report): ?>

                        <tr>
                            <td><?= htmlspecialchars($report['title']) ?></td>
                            <td><?= htmlspecialchars($report['description']) ?></td>
                            <td><?= htmlspecialchars($report['created_at'] ?? 'N/A') ?></td>
                            <td>
                                <?php
                                    $status = strtolower($report['status']);
                                    $class = match($status) {
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        'resolved' => 'bg-info text-dark',
                                        default => 'bg-warning text-dark'
                                    };
                                ?>

                                <span class="status-badge <?= $class ?>">
                                    <?= htmlspecialchars($report['status']) ?>
                                </span>
                                <?php if($status === 'resolved' && !empty($report['resolved_at'])): ?>
                                    <br><small class="text-muted">Resolved: <?= htmlspecialchars($report['resolved_at']) ?></small>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <?php endif; ?>

            <div class="mt-3">
                <a href="dashboard.php" class="btn btn-secondary">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>