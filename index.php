<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'] ?? 'Người dùng';
$role = $_SESSION['role'] ?? 'viewer';
$isAdmin = strtolower($role) === 'admin';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hệ thống Quản lý Sinh viên</title>
<!-- Link đến CSS tách riêng -->
<link rel="stylesheet" href="styles.css">
<button id="toggleDark">🌙 Dark Mode</button>
    <script src="darkmode.js">
    function toggleTheme() {
        document.body.classList.toggle('dark-mode');
    }
</script>
</head>
<body>
<header>
    <h1>Hệ thống Quản lý Sinh viên</h1>
    <div class="user-info">
        Xin chào, <strong><?= htmlspecialchars($username) ?></strong> (<?= htmlspecialchars($role) ?>)
        | <a href="logout.php">Đăng xuất</a>
</header>

<main>
    <h2>Chức năng</h2>
    <div class="menu-grid">
        <a href="manage_students.php" class="menu-item">
            <span>📚</span> Quản lý Sinh viên
        </a>
        <a href="manage_teachers.php" class="menu-item">
            <span>👨‍🏫</span> Quản lý Giảng viên
        </a>
        <a href="manage_courses.php" class="menu-item">
            <span>📘</span> Quản lý Môn học
        </a>
        <a href="manage_schedule.php" class="menu-item">
            <span>📅</span> Quản lý Lịch học
        </a>
        <a href="manage_scores.php" class="menu-item">
            <span>📝</span> Quản lý Điểm số
        </a>
        <?php if ($isAdmin): ?>
            <a href="manage_users.php" class="menu-item">
                <span>👤</span> Quản lý Người dùng
            </a>
            <a href="admin_dashboard.php" class="menu-item">
                <span>⚙️</span> Trang Quản trị
            </a>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
