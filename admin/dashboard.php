<?php
session_start();

if (
    !isset($_SESSION['user']) ||
    !isset($_SESSION['user']['role']) ||
    ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'super_admin')
) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db_config.php";

$filterId = trim($_GET['filter_id'] ?? '');
$filterStatus = trim($_GET['filter_status'] ?? '');

$sql = "SELECT * FROM reports WHERE 1=1";
$params = [];

if ($filterId !== '') {
    $sql .= " AND id = ?";
    $params[] = $filterId;
}

if ($filterStatus !== '') {
    $sql .= " AND status = ?";
    $params[] = $filterStatus;
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dashboard statistics
$total = count($reports);
$pending = 0;
$approved = 0;
$resolved = 0;
$rejected = 0;

foreach ($reports as $report) {
    $s = $report['status'] ?? '';
    if ($s === 'Pending') $pending++;
    elseif ($s === 'Approved') $approved++;
    elseif ($s === 'Resolved') $resolved++;
    elseif ($s === 'Rejected') $rejected++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="../Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background: #F56827;">
    <div class="container">

        <span class="navbar-brand">
            Community Reporting System - Admin
        </span>

        <div class="d-flex gap-2">

            <?php if ($_SESSION['user']['role'] === 'super_admin'): ?>
                <a href="super_dashboard.php"
                   class="btn btn-light">
                    Super Admin Panel
                </a>
            <?php endif; ?>

            <a href="../logout.php"
               class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>
</nav>

<div class="container mt-4">

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h2><?= $total ?></h2>
                    <p class="mb-0">Total Reports</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h2><?= $pending ?></h2>
                    <p class="mb-0">Pending Reports</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h2><?= $approved ?></h2>
                    <p class="mb-0">Approved Reports</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h2><?= $resolved ?></h2>
                    <p class="mb-0">Resolved Reports</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h2><?= $rejected ?></h2>
                    <p class="mb-0">Rejected Reports</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Filter Bar -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter by ID</label>
                    <input type="number" name="filter_id" class="form-control"
                           value="<?= htmlspecialchars($filterId) ?>"
                           placeholder="Enter report ID">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter by Status</label>
                    <select name="filter_status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?= $filterStatus === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= $filterStatus === 'Approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="Rejected" <?= $filterStatus === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                        <option value="Resolved" <?= $filterStatus === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="dashboard.php" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow border-0">

        <div class="card-header text-white" style="background: #F56827;">
            Community Reports
        </div>

        <div class="card-body">

            <?php if(empty($reports)): ?>

                <div class="alert alert-info">
                    No reports match your filters.
                </div>

            <?php else: ?>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">

                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>User</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Reported At</th>
                        <th>Status</th>
                        <th>Resolved At</th>
                        <th>Action</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php foreach($reports as $report): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($report['id'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($report['category'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($report['title'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($report['user_name'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($report['description'] ?? '') ?>
                        </td>

                        <td>

                            <?php if(!empty($report['image'])): ?>

                            <a href="../uploads/<?= htmlspecialchars($report['image']) ?>"
                               target="_blank">
                                <img
                                    src="../uploads/<?= htmlspecialchars($report['image']) ?>"
                                    width="120"
                                    class="img-thumbnail">
                            </a>
                                

                            <?php else: ?>

                                <span class="text-muted">
                                    No Image
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?= htmlspecialchars($report['created_at'] ?? '') ?>
                        </td>

                        <td>

                            <?php if(($report['status'] ?? '') === 'Pending'): ?>

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            <?php elseif(($report['status'] ?? '') === 'Approved'): ?>

                                <span class="badge bg-success">
                                    Approved
                                </span>

                            <?php elseif(($report['status'] ?? '') === 'Resolved'): ?>

                                <span class="badge bg-info text-dark">
                                    Resolved
                                </span>

                            <?php elseif(($report['status'] ?? '') === 'Rejected'): ?>

                                <span class="badge bg-danger">
                                    Rejected
                                </span>

                            <?php else: ?>

                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($report['status'] ?? 'Unknown') ?>
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?php if(!empty($report['resolved_at'])): ?>
                                <?= htmlspecialchars($report['resolved_at']) ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>

                        <td>

                            <?php if(($report['status'] ?? '') === 'Pending'): ?>

                                <a href="approve.php?id=<?= $report['id'] ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Approve this report?')">
                                    Approve
                                </a>
                                <a href="reject.php?id=<?= $report['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Reject this report?')">
                                    Reject
                                </a>

                            <?php elseif(($report['status'] ?? '') === 'Approved'): ?>

                                <a href="Resolve.php?id=<?= $report['id'] ?>"
                                   class="btn btn-info btn-sm"
                                   onclick="return confirm('Mark this report as resolved?')">
                                    Resolve
                                </a>

                            <?php else: ?>

                                <button
                                    class="btn btn-secondary btn-sm"
                                    disabled>
                                    <?= htmlspecialchars($report['status'] ?? 'Done') ?>
                                </button>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<script src="../Library/Bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>