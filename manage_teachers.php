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

// Xử lý xóa giảng viên
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM giangvien WHERE id=$id");
    header("Location: manage_teachers.php");
    exit;
}

// Tìm kiếm
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM giangvien WHERE têngv LIKE ? OR email LIKE ? OR khoa LIKE ? OR sdt LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ssss", $like, $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý giảng viên</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</head>
<body>
<header class="header">
    <h1>👨‍🏫 Quản lý giảng viên</h1>
    <div class="user-info">
        Xin chào, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong> 
        | <a href="index.php">🏠 Trang chính</a>
        | <a href="logout.php">Đăng xuất</a>
        | <button onclick="toggleTheme()">🌗 Chuyển chế độ</button>
    </div>
</header>

<main class="container">
    <form method="get" class="search-box">
        <input type="text" name="search" placeholder="Tìm theo tên, email, khoa, sdt..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Tìm kiếm</button>
        <a href="add_giangvien.php" class="btn-add">➕ Thêm giảng viên</a>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên GV</th>
            <th>Khoa</th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['têngv']) ?></td>
                <td><?= htmlspecialchars($row['khoa']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['sdt']) ?></td>
                <td>
                    <a href="edit_giangvien.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Sửa</a>
                    <a href="manage_teachers.php?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Xóa giảng viên này?')">🗑️ Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
