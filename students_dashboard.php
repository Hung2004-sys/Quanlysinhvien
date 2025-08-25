<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'sinhvien') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Sinh viên</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard">
    <h1>Xin chào, <?= htmlspecialchars($_SESSION['username']) ?> (Sinh viên)</h1>
    <p>Đây là trang dành cho sinh viên.</p>
    <ul>
        <li><a href="view_grades.php">Xem điểm</a></li>
        <li><a href="profile.php">Thông tin cá nhân</a></li>
    </ul>
    <a href="logout.php">Đăng xuất</a>
</div>
</body>
</html>
