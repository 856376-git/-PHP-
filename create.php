<?php
require 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $sku = $_POST['sku'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $imagePath = null;

    // Handle Image Upload Logic
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        // Ensure the directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        // Generate a unique filename using timestamp to prevent overwriting
        $fileName = time() . '_' . basename($_FILES['product_image']['name']);
        $targetFilePath = $uploadDir . $fileName;

        // Basic security check: only allow specific image extensions
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'png', 'jpeg', 'gif', 'webp'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetFilePath)) {
                $imagePath = $targetFilePath; // Save the path for database insertion
            }
        }
    }

    $sql = "INSERT INTO products (name, sku, quantity, price, image_path) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $sku, $quantity, $price, $imagePath]);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Inbound - WMS MAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Segoe UI', sans-serif;}
        .form-card { width: 100%; max-width: 550px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; }
        .card-header { background: #0d6efd; color: white; border-radius: 20px 20px 0 0 !important; text-align: center; padding: 20px; }
    </style>
</head>
<body>
<div class="card form-card">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-truck-loading"></i> New Product Inbound</h4>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="create.php" enctype="multipart/form-data">

            <div class="mb-4">
                <label for="product_image" class="form-label fw-bold"><i class="fas fa-image text-primary"></i> Product Image</label>
                <input class="form-control" type="file" id="product_image" name="product_image" accept="image/*">
                <div class="form-text">Supported formats: JPG, PNG, GIF, WEBP.</div>
            </div>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="name" name="name" placeholder="Product Name" required>
                <label for="name"><i class="fas fa-box text-muted"></i> Product Name</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="sku" name="sku" placeholder="SKU Number" required>
                <label for="sku"><i class="fas fa-barcode text-muted"></i> SKU Number</label>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" required>
                        <label for="quantity"><i class="fas fa-cubes text-muted"></i> Quantity</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Unit Price" required>
                        <label for="price"><i class="fas fa-dollar-sign text-muted"></i> Unit Price ($)</label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save Inbound</button>
                <a href="index.php" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>