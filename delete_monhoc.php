<?php
session_start();
if(!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit; 
}

$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Lỗi: " . $conn->connect_error);

if (!isset($_GET['id'])) {
    die("❌ Không tìm thấy ID môn học!");
}

$id = (int)$_GET['id'];

// Xoá môn học
$stmt = $conn->prepare("DELETE FROM monhoc WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manage_courses.php");
    exit;
} else {
    die("❌ Lỗi khi xoá môn học!");
}
