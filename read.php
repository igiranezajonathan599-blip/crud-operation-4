<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = getUserById($conn, $id);

if (!$user) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - <?php echo APP_NAME; ?></title>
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
            <div class="card-header">User Details</div>
            
            <table style="width: 100%;">
                <tr><th style="width: 150px;">ID</th><td><?php echo $user['id']; ?></td></tr>
                <tr><th>First Name</th><td><?php echo $user['first_name']; ?></td></tr>
                <tr><th>Last Name</th><td><?php echo $user['last_name']; ?></td></tr>
                <tr><th>Email</th><td><?php echo $user['email']; ?></td></tr>
                <tr><th>Phone</th><td><?php echo $user['phone'] ?: 'N/A'; ?></td></tr>
                <tr><th>Address</th><td><?php echo nl2br($user['address']) ?: 'N/A'; ?></td></tr>
                <tr><th>City</th><td><?php echo $user['city'] ?: 'N/A'; ?></td></tr>
                <tr><th>State</th><td><?php echo $user['state'] ?: 'N/A'; ?></td></tr>
                <tr><th>Zip Code</th><td><?php echo $user['zip_code'] ?: 'N/A'; ?></td></tr>
                <tr><th>Country</th><td><?php echo $user['country'] ?: 'N/A'; ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo $user['date_of_birth'] ?: 'N/A'; ?></td></tr>
                <tr><th>Gender</th><td><?php echo ucfirst($user['gender'] ?: 'N/A'); ?></td></tr>
                <tr><th>Status</th><td><?php echo ucfirst($user['status']); ?></td></tr>
                <tr><th>Created At</th><td><?php echo date('d-m-Y H:i:s', strtotime($user['created_at'])); ?></td></tr>
                <tr><th>Updated At</th><td><?php echo date('d-m-Y H:i:s', strtotime($user['updated_at'])); ?></td></tr>
            </table>
            
            <div style="margin-top: 20px;">
                <a href="update.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">Edit User</a>
                <a href="index.php" class="btn">Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>