<?php
require_once 'config.php';

$keyword = isset($_GET['q']) ? $_GET['q'] : '';
$products = [];

if (!empty($keyword)) {
    $products = searchProducts($conn, $keyword);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Search - <?php echo APP_NAME; ?></title>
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
            <div class="card-header">
                Product Search Results for: "<?php echo htmlspecialchars($keyword); ?>"
                <a href="products.php" style="float: right;">Back to All Products</a>
            </div>
            
            <div class="search-box">
                <form method="GET" action="search-product.php" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="q" placeholder="Search products..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Quantity</th><th>Category</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($products) > 0): ?>
                            <?php foreach($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></small>
                                <td><?php echo $product['name']; ?></small>
                                <td><?php echo substr($product['description'], 0, 50); ?>...</small>
                                <td>$<?php echo number_format($product['price'], 2); ?></small>
                                <td><?php echo $product['quantity']; ?></small>
                                <td><?php echo $product['category']; ?></small>
                                <td><?php echo str_replace('_', ' ', $product['status']); ?></small>
                                <td>
                                    <a href="read-product.php?id=<?php echo $product['id']; ?>" class="btn btn-info">View</a>
                                    <a href="update-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Edit</a>
                                    <a href="delete.php?id=<?php echo $product['id']; ?>&type=product" class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                                </small>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align: center;">No products found</small></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>