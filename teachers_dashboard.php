<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'giangvien') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Giảng viên</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard">
    <h1>Xin chào, <?= htmlspecialchars($_SESSION['username']) ?> (Giảng viên)</h1>
    <p>Đây là trang dành cho giảng viên.</p>
    <ul>
        <li><a href="manage_grades.php">Quản lý điểm sinh viên</a></li>
        <li><a href="profile.php">Thông tin cá nhân</a></li>
    </ul>
    <a href="logout.php">Đăng xuất</a>
</div>
</body>
</html>
