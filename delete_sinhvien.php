<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

$masinhvien = $_GET['masinhvien'] ?? 0;

$stmt = $conn->prepare("DELETE FROM sinhvien WHERE masinhvien=?");
$stmt->bind_param("i", $masinhvien);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    die("Xóa thất bại: " . $stmt->error);
}
