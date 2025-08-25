<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Kết nối CSDL
$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) {
    die("Lỗi kết nối: " . $conn->connect_error);
}

// Xử lý xóa điểm
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM diem WHERE id=$id");
    header("Location: manage_scores.php");
    exit;
}

// Truy vấn lấy dữ liệu điểm kèm sinh viên
$sql = "SELECT d.id, sv.masinhvien, sv. ten, d.monhoc,
               d.diemtp1, d.diemtp2, d.diemkt, d.diemthi, d.diemtk
        FROM diem d
        JOIN sinhvien sv ON d.masinhvien = sv.masinhvien
        ORDER BY sv.masinhvien ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm số</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</head>
<body>
<header class="header">
    <h1>📝 Quản lý điểm số</h1>
    <div class="user-info">
        <a href="index.php">🏠 Trang chính</a> | 
        <a href="logout.php">Đăng xuất</a> |
        <a href="add_diemso.php" class="btn">➕ Nhập điểm</a>
        <button onclick="toggleTheme()">🌗 Chế độ</button>
    </div>
</header>

<main class="container">
    <table border="1">
        <tr>
            <th>STT</th>
            <th>Mã sinh viên</th>
            <th>Họ tên</th>
            <th>Môn học</th>
            <th>Điểm TP1</th>
            <th>Điểm TP2</th>
            <th>Điểm KT</th>
            <th>Điểm Thi</th>
            <th>Điểm TK</th>
            <th>Hành động</th>
        </tr>
        <?php 
        $stt = 1;
        while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $stt++ ?></td>
            <td><?= htmlspecialchars($row['masinhvien']) ?></td>
            <td><?= htmlspecialchars($row['ten']) ?></td>
            <td><?= htmlspecialchars($row['monhoc']) ?></td>
            <td><?= $row['diemtp1'] ?></td>
            <td><?= $row['diemtp2'] ?></td>
            <td><?= $row['diemkt'] ?></td>
            <td><?= $row['diemthi'] ?></td>
            <td><?= $row['diemtk'] ?></td>
            <td>
                <a href="edit_diemso.php?id=<?= $row['id'] ?>">✏️Sửa
                <a href="manage_scores.php?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa điểm này?')">🗑️Xóa</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
