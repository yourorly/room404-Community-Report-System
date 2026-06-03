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

$users = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$reportCount = $pdo->query("SELECT COUNT(*) FROM reports")->fetchColumn();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Admin Dashboard</title>
<link href="../Library/Bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background: #212529;">
    <div class="container">
        <span class="navbar-brand">
            <strong>Super Admin Panel</strong> — User Management
        </span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-warning">Reports Dashboard</a>
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Danger Zone -->
    <div class="card shadow border-0 mb-4">
        <div class="card-header text-white" style="background: #dc3545;">
            Danger Zone
        </div>
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <strong>Clear All Reports</strong>
                <p class="mb-0 text-muted">This will permanently delete all <?= $reportCount ?> report(s). This cannot be undone.</p>
            </div>
            <button class="btn btn-danger"
                    onclick="confirmClear()">
                Clear All Reports
            </button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow border-0">
        <div class="card-header text-white" style="background: #212529;">
            Manage Users
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id']) ?></td>
                            <td><?= htmlspecialchars($u['name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <?php if ($u['role'] === 'super_admin'): ?>
                                    <span class="badge bg-dark">Super Admin</span>
                                <?php elseif ($u['role'] === 'admin'): ?>
                                    <span class="badge bg-primary">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <button class="btn btn-sm btn-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal"
                                                data-id="<?= $u['id'] ?>"
                                                data-name="<?= htmlspecialchars($u['name']) ?>"
                                                data-email="<?= htmlspecialchars($u['email']) ?>">
                                            Edit
                                        </button>
                                        <form method="POST" action="change_role.php" style="display:inline;">
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                            <select name="new_role" class="form-select form-select-sm d-inline w-auto"
                                                    onchange="this.form.submit()">
                                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">You</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="update_user.php">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="editUserId">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password <small class="text-muted">(leave blank to keep current)</small></label>
                        <input type="password" name="password" class="form-control" minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_user" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Clear All Reports Form -->
<form method="POST" action="clear_reports.php" id="clearForm" style="display:none;"></form>

<script src="../Library/Bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    document.getElementById('editUserId').value = btn.getAttribute('data-id');
    document.getElementById('editName').value = btn.getAttribute('data-name');
    document.getElementById('editEmail').value = btn.getAttribute('data-email');
});

function confirmClear() {
    if (confirm('Are you sure you want to delete ALL reports? This cannot be undone.')) {
        document.getElementById('clearForm').submit();
    }
}
</script>

</body>
</html>
