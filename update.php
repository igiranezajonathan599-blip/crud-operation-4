<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = getUserById($conn, $id);

if (!$user) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'state' => $_POST['state'],
        'zip_code' => $_POST['zip_code'],
        'country' => $_POST['country'],
        'date_of_birth' => $_POST['date_of_birth'],
        'gender' => $_POST['gender']
    ];
    
    if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email'])) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        if (updateUser($conn, $id, $data)) {
            $success = 'User updated successfully!';
            $user = getUserById($conn, $id);
        } else {
            $error = 'Failed to update user: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - <?php echo APP_NAME; ?></title>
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
            <div class="card-header">Edit User</div>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" value="<?php echo $user['first_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" value="<?php echo $user['last_name']; ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?php echo $user['phone']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="3"><?php echo $user['address']; ?></textarea>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" value="<?php echo $user['city']; ?>">
                    </div>
                    <div class="form-group">
                        <label>State</label>
                        <input type="text" name="state" value="<?php echo $user['state']; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>Zip Code</label>
                        <input type="text" name="zip_code" value="<?php echo $user['zip_code']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Country</label>
                        <input type="text" name="country" value="<?php echo $user['country']; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" value="<?php echo $user['date_of_birth']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">Select Gender</option>
                            <option value="male" <?php echo $user['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo $user['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo $user['gender'] == 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update User</button>
                <a href="index.php" class="btn">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>