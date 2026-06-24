<?php
require 'db.php';
$id = $_GET['id'] ?? null;
if (!$id) { die('Product ID not found!'); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE products SET name=?, sku=?, quantity=?, price=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['sku'], $_POST['quantity'], $_POST['price'], $id]);
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - WMS MAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Segoe UI', sans-serif;}
        .form-card { width: 100%; max-width: 500px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; }
        .card-header { background: #198754; color: white; border-radius: 20px 20px 0 0 !important; text-align: center; padding: 20px; }
    </style>
</head>
<body>
<div class="card form-card">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-tools"></i> Update Product Info (ID: <?= htmlspecialchars($product['id']) ?>)</h4>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                <label for="name"><i class="fas fa-box text-muted"></i> Product Name</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="sku" name="sku" value="<?= htmlspecialchars($product['sku']) ?>" required>
                <label for="sku"><i class="fas fa-barcode text-muted"></i> SKU Number</label>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="quantity" name="quantity" value="<?= htmlspecialchars($product['quantity']) ?>" required>
                        <label for="quantity"><i class="fas fa-cubes text-muted"></i> Stock Quantity</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                        <label for="price"><i class="fas fa-dollar-sign text-muted"></i> Unit Price ($)</label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-check"></i> Save Changes</button>
                <a href="index.php" class="btn btn-light"><i class="fas fa-times"></i> Cancel & Return</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>