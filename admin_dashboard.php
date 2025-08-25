<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điều khiển Admin</title>
    <link rel="stylesheet" href="styles.css">
    <button id="toggleDark">🌙 Dark Mode</button>
    <script src="darkmode.js"></script>

</head>
<body>
    <h2>👑 Bảng điều khiển Quản trị viên</h2>

    <ul>
        <li><a href="manage_students.php">📘 Quản lý sinh viên</a></li>
        <li><a href="manage_users.php">👤 Quản lý người dùng</a></li>
    </ul>

    <p><a href="index.php">⬅ Về trang chính</a></p>
    <p><a href="logout.php" class="logout-btn">🚪 Đăng xuất</a></p>
</body>
</html>
