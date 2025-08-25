<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Lỗi: " . $conn->connect_error);

// Xóa môn học
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM monhoc WHERE id = $id");
    header("Location: manage_courses.php");
    exit;
}

// Tìm kiếm
$search = $_GET['search'] ?? "";
$stmt = $conn->prepare("SELECT id, tenmonhoc, sotinchi FROM monhoc WHERE tenmonhoc LIKE ?");
$like = "%$search%";
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý môn học</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</head>
<body>
<header class="header">
    <h1>📘 Quản lý môn học</h1>
    <div class="user-info">
        <a href="index.php">🏠 Trang chủ</a> | 
        <a href="logout.php">🚪 Đăng xuất</a> | 
        <button onclick="toggleTheme()">🌗</button>
    </div>
</header>

<main class="container">
    <form method="get" class="search-box">
        <input type="text" name="search" placeholder="🔍 Tìm môn học..." value="<?=htmlspecialchars($search)?>">
        <button type="submit">Tìm</button>
        <a href="add_monhoc.php" class="btn">➕ Thêm môn học</a>
    </form>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Tên môn học</th>
            <th>Số tín chỉ</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?=$row['id']?></td>
            <td><?=htmlspecialchars($row['tenmonhoc'])?></td>
            <td><?=$row['sotinchi']?></td>
            <td>
                <a href="edit_monhoc.php?id=<?=$row['id']?>">✏️ Sửa</a> | 
                <a href="manage_courses.php?delete=<?=$row['id']?>" onclick="return confirm('Xóa môn học này?')">🗑️ Xóa</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
