<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Kiểm tra trùng username
$sql = "SELECT * FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Tên đăng nhập đã tồn tại!";
    header("Location: register.php");
    exit;
}

// Thêm user mới
$sql = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    $_SESSION['error'] = "Lỗi khi đăng ký!";
    header("Location: register.php");
}
