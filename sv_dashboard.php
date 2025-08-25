<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'sinhvien') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang sinh viên</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Xin chào Sinh viên, <?= $_SESSION['username'] ?>!</h1>
    <ul>
        <li><a href="profile.php">Xem thông tin cá nhân</a></li>
        <li><a href="view_scores.php">Xem điểm</a></li>
        <li><a href="schedule.php">Xem lịch học</a></li>
    </ul>
    <a href="logout.php">Đăng xuất</a>
</body>
</html>
