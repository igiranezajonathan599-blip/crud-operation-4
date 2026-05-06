<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($conn, $id);

if (!$product) {
    header('Location: products.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h2><?php echo APP_NAME; ?></h2>
        <div class="nav-links">
            <a href="index.php">Users</a>
            <a href="products.php">Products</a>
            <a href="create.php">Add User</a>
            <a href="create-product.php">Add Product</a>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <div class="card-header">Product Details</div>
            
            <table style="width: 100%;">
                <tr><th style="width: 150px;">ID</th><td><?php echo $product['id']; ?></td></tr>
                <tr><th>Product Name</th><td><?php echo $product['name']; ?></small></tr>
                <tr><th>Description</th><td><?php echo nl2br($product['description']) ?: 'N/A'; ?></small></tr>
                <tr><th>Price</th><td>$<?php echo number_format($product['price'], 2); ?></small></tr>
                <tr><th>Quantity</th><td><?php echo $product['quantity']; ?> units</small></tr>
                <tr><th>Category</th><td><?php echo $product['category'] ?: 'N/A'; ?></small></tr>
                <tr><th>Status</th><td><?php echo str_replace('_', ' ', ucfirst($product['status'])); ?></small></tr>
                <tr><th>Created At</th><td><?php echo date('d-m-Y H:i:s', strtotime($product['created_at'])); ?></small></tr>
            </table>
            
            <div style="margin-top: 20px;">
                <a href="update-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Edit Product</a>
                <a href="products.php" class="btn">Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>