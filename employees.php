<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM employees ORDER BY id DESC");
$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees - WMS MAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #4361ee; --sidebar-bg: #2b2d42; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; background-color: var(--sidebar-bg); color: white; padding-top: 20px; z-index: 1000; }
        .sidebar-brand { font-size: 1.5rem; font-weight: bold; text-align: center; margin-bottom: 30px; letter-spacing: 2px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 15px 25px; transition: 0.2s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--primary-color); }
        .main-content { margin-left: 250px; padding: 30px; }
        .emp-card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: none; }
        .avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand"><i class="fas fa-layer-group text-primary"></i> WMS MAX</div>
    <a href="index.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="create.php"><i class="fas fa-box-open me-2"></i> Inbound</a>
    <a href="outbound.php"><i class="fas fa-truck-moving me-2"></i> Outbound</a>
    <a href="employees.php" class="active"><i class="fas fa-users me-2"></i> Employees</a>
    <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-sitemap text-primary"></i> Organization & Personnel</h2>
        <button class="btn btn-primary"><i class="fas fa-user-plus"></i> Add Employee</button>
    </div>

    <div class="card emp-card">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th class="ps-4">Employee Info</th>
                    <th>Emp No.</th>
                    <th>Role</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($emp['name']) ?>&background=random&color=fff" class="avatar me-3">
                                <div>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($emp['name']) ?></div>
                                    <div class="text-muted small">Joined: <?= date('Y-m-d', strtotime($emp['created_at'])) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="font-monospace text-muted"><?= htmlspecialchars($emp['emp_no']) ?></td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1"><i class="fas fa-user-tie"></i> <?= htmlspecialchars($emp['role']) ?></span></td>
                        <td><i class="fas fa-mobile-alt text-muted"></i> <?= htmlspecialchars($emp['phone']) ?></td>
                        <td>
                            <?php if($emp['status'] == 'active'): ?>
                                <span class="badge bg-success rounded-pill">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="pe-4 text-end">
                            <button class="btn btn-sm btn-light border"><i class="fas fa-edit text-primary"></i> Transfer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>