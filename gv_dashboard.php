<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giangvien') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang giảng viên</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Xin chào Giảng viên, <?= $_SESSION['username'] ?>!</h1>
    <ul>
        <li><a href="enter_scores.php">Nhập/Sửa điểm</a></li>
        <li><a href="student_list.php">Xem danh sách sinh viên lớp dạy</a></li>
    </ul>
    <a href="logout.php">Đăng xuất</a>
</body>
</html>
