<?php
require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$products = getPaginatedData($conn, 'products', $page);
$total_products = getTotalCount($conn, 'products');
$total_pages = ceil($total_products / ITEMS_PER_PAGE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo APP_NAME; ?></title>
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
                <span>Product Management</span>
                <a href="create-product.php" class="btn btn-success">+ Add New Product</a>
            </div>
            
            <div class="search-box">
                <form method="GET" action="search-product.php" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="q" placeholder="Search products by name, description, category..." value="<?php echo $_GET['q'] ?? ''; ?>">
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
                                <td>
                                    <span class="badge" style="background: 
                                        <?php echo $product['status'] == 'available' ? '#27ae60' : ($product['status'] == 'out_of_stock' ? '#e74c3c' : '#95a5a6'); ?>; 
                                        color: white; padding: 3px 8px; border-radius: 3px;">
                                        <?php echo str_replace('_', ' ', $product['status']); ?>
                                    </span>
                                </small>
                                <td>
                                    <a href="read-product.php?id=<?php echo $product['id']; ?>" class="btn btn-info">View</a>
                                    <a href="update-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Edit</a>
                                    <a href="delete.php?id=<?php echo $product['id']; ?>&type=product" class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                                </small>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align: center;">No products found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($total_pages > 1): ?>
            <div style="margin-top: 20px; text-align: center;">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="btn <?php echo $i == $page ? 'btn-primary' : 'btn'; ?>" style="margin: 2px;"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>