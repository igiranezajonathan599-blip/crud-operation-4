<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'crud_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

define('APP_NAME', 'CRUD System');
define('APP_URL', 'http://localhost/crud-system');
define('ITEMS_PER_PAGE', 10);

date_default_timezone_set('Asia/Kolkata');

function getTable($conn, $table) {
    $query = "SELECT * FROM $table ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getUserById($conn, $id) {
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function getProductById($conn, $id) {
    $query = "SELECT * FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

function createUser($conn, $data) {
    $query = "INSERT INTO users (first_name, last_name, email, phone, address, city, state, zip_code, country, date_of_birth, gender) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssssssssss", 
        $data['first_name'], $data['last_name'], $data['email'], $data['phone'], 
        $data['address'], $data['city'], $data['state'], $data['zip_code'], 
        $data['country'], $data['date_of_birth'], $data['gender']
    );
    return mysqli_stmt_execute($stmt);
}

function updateUser($conn, $id, $data) {
    $query = "UPDATE users SET first_name=?, last_name=?, email=?, phone=?, address=?, city=?, state=?, zip_code=?, country=?, date_of_birth=?, gender=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssssssssssi", 
        $data['first_name'], $data['last_name'], $data['email'], $data['phone'], 
        $data['address'], $data['city'], $data['state'], $data['zip_code'], 
        $data['country'], $data['date_of_birth'], $data['gender'], $id
    );
    return mysqli_stmt_execute($stmt);
}

function deleteUser($conn, $id) {
    $query = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    return mysqli_stmt_execute($stmt);
}

function createProduct($conn, $data) {
    $query = "INSERT INTO products (name, description, price, quantity, category, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssdiss", 
        $data['name'], $data['description'], $data['price'], $data['quantity'], $data['category'], $data['status']
    );
    return mysqli_stmt_execute($stmt);
}

function updateProduct($conn, $id, $data) {
    $query = "UPDATE products SET name=?, description=?, price=?, quantity=?, category=?, status=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssdissi", 
        $data['name'], $data['description'], $data['price'], $data['quantity'], $data['category'], $data['status'], $id
    );
    return mysqli_stmt_execute($stmt);
}

function deleteProduct($conn, $id) {
    $query = "DELETE FROM products WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    return mysqli_stmt_execute($stmt);
}

function searchUsers($conn, $keyword) {
    $keyword = "%{$keyword}%";
    $query = "SELECT * FROM users WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ? OR city LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $keyword, $keyword, $keyword, $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function searchProducts($conn, $keyword) {
    $keyword = "%{$keyword}%";
    $query = "SELECT * FROM products WHERE name LIKE ? OR description LIKE ? OR category LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sss", $keyword, $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getTotalCount($conn, $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
    return mysqli_fetch_assoc($result)['total'];
}

function getPaginatedData($conn, $table, $page, $perPage = ITEMS_PER_PAGE) {
    $offset = ($page - 1) * $perPage;
    $query = "SELECT * FROM $table ORDER BY id DESC LIMIT $offset, $perPage";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
