<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($conn, $id);

if (!$product) {
    header('Location: products.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'price' => $_POST['price'],
        'quantity' => $_POST['quantity'],
        'category' => $_POST['category'],
        'status' => $_POST['status']
    ];
    
    if (empty($data['name']) || empty($data['price'])) {
        $error = 'Please fill in all required fields';
    } elseif (!is_numeric($data['price']) || $data['price'] < 0) {
        $error = 'Please enter a valid price';
    } else {
        if (updateProduct($conn, $id, $data)) {
            $success = 'Product updated successfully!';
            $product = getProductById($conn, $id);
        } else {
            $error = 'Failed to update product: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - <?php echo APP_NAME; ?></title>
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
            <div class="card-header">Edit Product</div>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"><?php echo $product['description']; ?></textarea>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>Price *</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" name="category" value="<?php echo $product['category']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="available" <?php echo $product['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                            <option value="out_of_stock" <?php echo $product['status'] == 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                            <option value="discontinued" <?php echo $product['status'] == 'discontinued' ? 'selected' : ''; ?>>Discontinued</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="products.php" class="btn">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>