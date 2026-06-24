<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM outbound_orders ORDER BY id DESC");
$orders = $stmt->fetchAll();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM outbound_orders WHERE status = 'pending'")->fetchColumn();
$shippedCount = $pdo->query("SELECT COUNT(*) FROM outbound_orders WHERE status = 'shipped'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Outbound Logistics - WMS MAX</title>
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
        .order-card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: none; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand"><i class="fas fa-layer-group text-primary"></i> WMS MAX</div>
    <a href="index.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="create.php"><i class="fas fa-box-open me-2"></i> Inbound</a>
    <a href="outbound.php" class="active"><i class="fas fa-truck-moving me-2"></i> Outbound</a>
    <a href="employees.php"><i class="fas fa-users me-2"></i> Employees</a>
    <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-truck-loading text-primary"></i> Outbound Dispatch Center</h2>
        <div class="d-flex gap-2">
            <button class="btn btn-warning text-dark"><i class="fas fa-clock"></i> Pending (<?= $pendingCount ?>)</button>
            <button class="btn btn-info text-white"><i class="fas fa-shipping-fast"></i> In Transit (<?= $shippedCount ?>)</button>
        </div>
    </div>

    <div class="card order-card">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                <tr>
                    <th>Order No.</th>
                    <th>Product Details</th>
                    <th>Quantity</th>
                    <th>Destination</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= htmlspecialchars($order['order_no']) ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($order['product_name']) ?></td>
                        <td><span class="badge bg-secondary rounded-pill px-3"><?= htmlspecialchars($order['quantity']) ?> Units</span></td>
                        <td class="text-muted" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($order['destination']) ?>">
                            <i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($order['destination']) ?>
                        </td>
                        <td>
                            <?php
                            if($order['status'] == 'pending') echo '<span class="badge bg-warning text-dark"><i class="fas fa-box"></i> Pending</span>';
                            elseif($order['status'] == 'shipped') echo '<span class="badge bg-info"><i class="fas fa-truck"></i> In Transit</span>';
                            else echo '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Delivered</span>';
                            ?>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($order['created_at']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">Print</button>
                            <button class="btn btn-sm btn-outline-secondary">Track</button>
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