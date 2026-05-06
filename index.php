<?php
require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$users = getPaginatedData($conn, 'users', $page);
$total_users = getTotalCount($conn, 'users');
$total_pages = ceil($total_users / ITEMS_PER_PAGE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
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
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Total Users</div>
                <div class="stat-number"><?php echo $total_users; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Products</div>
                <div class="stat-number"><?php echo getTotalCount($conn, 'products'); ?></div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <span>User Management</span>
                <a href="create.php" class="btn btn-success">+ Add New User</a>
            </div>
            
            <div class="search-box">
                <form method="GET" action="search.php" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="q" placeholder="Search users by name, email, phone..." value="<?php echo $_GET['q'] ?? ''; ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Phone</th><th>City</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($users) > 0): ?>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></small>
                                <td><?php echo $user['first_name']; ?></small>
                                <td><?php echo $user['last_name']; ?></small>
                                <td><?php echo $user['email']; ?></small>
                                <td><?php echo $user['phone']; ?></small>
                                <td><?php echo $user['city']; ?></small>
                                <td>
                                    <span class="badge" style="background: <?php echo $user['status'] == 'active' ? '#27ae60' : '#e74c3c'; ?>; color: white; padding: 3px 8px; border-radius: 3px;">
                                        <?php echo $user['status']; ?>
                                    </span>
                                </small>
                                <td>
                                    <a href="read.php?id=<?php echo $user['id']; ?>" class="btn btn-info">View</a>
                                    <a href="update.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">Edit</a>
                                    <a href="delete.php?id=<?php echo $user['id']; ?>&type=user" class="btn btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                </small>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align: center;">No users found</td></tr>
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