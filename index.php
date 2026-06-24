<?php
require 'db.php';

// ==========================================
// 1. Complex Business Logic: KPI Statistics
// ==========================================
// Total SKUs
$totalSkus = $pdo->query("SELECT COUNT(id) FROM products")->fetchColumn();

// Total Stock Units
$totalItems = $pdo->query("SELECT SUM(quantity) FROM products")->fetchColumn() ?: 0;

// Total Asset Value (Quantity * Price)
$totalValue = $pdo->query("SELECT SUM(quantity * price) FROM products")->fetchColumn() ?: 0;

// Low Stock Alert (Less than 10 units)
$lowStockWarning = $pdo->query("SELECT COUNT(id) FROM products WHERE quantity < 10")->fetchColumn();

// ==========================================
// 2. Complex Business Logic: Chart.js Data Source
// ==========================================
// Get top 5 products by quantity for the doughnut chart
$chartStmt = $pdo->query("SELECT name, quantity FROM products ORDER BY quantity DESC LIMIT 5");
$chartData = $chartStmt->fetchAll();
$chartLabels = json_encode(array_column($chartData, 'name'));
$chartValues = json_encode(array_column($chartData, 'quantity'));

// ==========================================
// 3. Complex Business Logic: Search Engine
// ==========================================
$searchQuery = $_GET['search'] ?? '';
if (!empty($searchQuery)) {
    // Fuzzy search by Name or SKU
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR sku LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$searchQuery%", "%$searchQuery%"]);
} else {
    // Default: fetch all
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS Enterprise Core Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root { --primary-color: #4361ee; --sidebar-bg: #2b2d42; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; overflow-x: hidden; }

        /* Sidebar Styles */
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; background-color: var(--sidebar-bg); color: white; padding-top: 20px; transition: 0.3s; z-index: 1000; }
        .sidebar-brand { font-size: 1.5rem; font-weight: bold; text-align: center; margin-bottom: 30px; letter-spacing: 2px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 15px 25px; transition: 0.2s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--primary-color); }

        /* Main Content Styles */
        .main-content { margin-left: 250px; padding: 30px; transition: 0.3s; }

        /* KPI Card Styles */
        .kpi-card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s; overflow: hidden; }
        .kpi-card:hover { transform: translateY(-5px); }
        .icon-box { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }

        /* Table Styles */
        .data-table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .table-hover tbody tr:hover { background-color: #f8f9fc; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-layer-group text-primary"></i> WMS MAX
    </div>
    <a href="index.php" class="active"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="create.php"><i class="fas fa-box-open me-2"></i> Inbound</a>
    <a href="outbound.php"><i class="fas fa-truck-moving me-2"></i> Outbound</a>
    <a href="forecast.php"><i class="fas fa-magic me-2"></i> Sales Forecast</a>
    <a href="employees.php"><i class="fas fa-users me-2"></i> Employees</a>
    <a href="settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
</div>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Dashboard Overview</h2>
            <p class="text-muted">Welcome back, Super Admin! All systems are running smoothly.</p>
        </div>
        <div class="d-flex gap-3">
            <form method="GET" action="index.php" class="d-flex">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0" placeholder="Search by Name or SKU..." value="<?= htmlspecialchars($searchQuery) ?>">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </form>
            <a href="create.php" class="btn btn-success shadow-sm d-flex align-items-center gap-2">
                <i class="fas fa-plus"></i> New Inbound
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Asset Value</div>
                            <div class="h3 mb-0 fw-bold text-gray-800">$<?= number_format($totalValue, 2) ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-box bg-primary text-white"><i class="fas fa-dollar-sign"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Stock Units</div>
                            <div class="h3 mb-0 fw-bold text-gray-800"><?= number_format($totalItems) ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-box bg-success text-white"><i class="fas fa-boxes"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total SKUs</div>
                            <div class="h3 mb-0 fw-bold text-gray-800"><?= number_format($totalSkus) ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-box bg-info text-white"><i class="fas fa-tags"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-danger h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Restock Needed</div>
                            <div class="h3 mb-0 fw-bold text-gray-800"><?= number_format($lowStockWarning) ?></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-box bg-danger text-white"><i class="fas fa-exclamation-triangle"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-pie me-1"></i> Top 5 Inventory Levels</h6>
                </div>
                <div class="card-body">
                    <?php if(empty($chartData)): ?>
                        <div class="text-center text-muted mt-5">No data available for analysis</div>
                    <?php else: ?>
                        <canvas id="stockChart"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="data-table-container h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-secondary mb-0"><i class="fas fa-list-alt me-2"></i> Detailed Product List</h5>
                    <?php if(!empty($searchQuery)): ?>
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">Clear Search</a>
                    <?php endif; ?>
                </div>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th>Image</th>
                            <th>Name / SKU</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <?php
                                    // Check if product has an uploaded image, otherwise use a placeholder
                                    if (!empty($product['image_path']) && file_exists($product['image_path'])) {
                                        $imgUrl = htmlspecialchars($product['image_path']);
                                    } else {
                                        // Generate an avatar placeholder if no image exists
                                        $imgUrl = "https://ui-avatars.com/api/?name=" . urlencode($product['name']) . "&background=random&color=fff&size=100";
                                    }
                                    ?>
                                    <img src="<?= $imgUrl ?>" class="product-img" alt="Product">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($product['name']) ?></div>
                                    <div class="small text-muted"><i class="fas fa-barcode"></i> <?= htmlspecialchars($product['sku']) ?></div>
                                </td>
                                <td>
                                    <?php if($product['quantity'] < 10): ?>
                                        <span class="badge bg-danger">Only <?= $product['quantity'] ?> left</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">In Stock (<?= $product['quantity'] ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-danger">$<?= number_format($product['price'], 2) ?></td>
                                <td>
                                    <div class="btn-group shadow-sm">
                                        <a href="update.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-light border" title="Edit"><i class="fas fa-edit text-primary"></i></a>
                                        <button onclick="confirmDelete(<?= $product['id'] ?>)" class="btn btn-sm btn-light border" title="Delete"><i class="fas fa-trash-alt text-danger"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($products)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No records found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div> <script>
    <?php if(!empty($chartData)): ?>
    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= $chartLabels ?>,
            datasets: [{
                data: <?= $chartValues ?>,
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
    <?php endif; ?>

    // SweetAlert2 Delete Confirmation Logic
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to permanently delete this product record!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#2b2d42',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete.php?id=' + id;
            }
        })
    }
</script>
</body>
</html>