<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Kết nối CSDL
$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Xử lý xóa sinh viên
if (isset($_GET['delete'])) {
    $masv = (int)$_GET['delete'];
    $conn->query("DELETE FROM sinhvien WHERE masinhvien=$masv");
    header("Location: manage_students.php");
    exit;
}

// Tìm kiếm
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM sinhvien WHERE ten LIKE ? OR email LIKE ? OR nganh LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</head>
<body>
<header class="header">
    <h1>📚 Quản lý sinh viên</h1>
    <div class="user-info">
        Xin chào, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong> 
        | <a href="index.php">🏠 Trang chính</a>
        | <a href="logout.php">Đăng xuất</a>
        | <button onclick="toggleTheme()">🌗 Chuyển chế độ</button>
    </div>
</header>

<main class="container">
    <form method="get" class="search-box">
        <input type="text" name="search" placeholder="Tìm theo tên, email, ngành..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Tìm kiếm</button>
        <a href="add_sinhvien.php" class="btn-add">➕ Thêm sinh viên</a>
    </form>

    <table>
        <tr>
            <th>Mã SV</th>
            <th>Tên</th>
            <th>Tuổi</th>
            <th>Email</th>
            <th>Ngành</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['masinhvien'] ?></td>
                <td><?= htmlspecialchars($row['ten']) ?></td>
                <td><?= $row['tuoi'] ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['nganh']) ?></td>
                <td>
                    <a href="edit_sinhvien.php?masinhvien=<?= $row['masinhvien'] ?>" class="btn-edit">✏️ Sửa</a>
                    <a href="manage_students.php?delete=<?= $row['masinhvien'] ?>" class="btn-delete" onclick="return confirm('Xóa sinh viên này?')">🗑️ Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
