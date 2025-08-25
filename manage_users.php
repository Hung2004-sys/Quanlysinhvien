<?php
session_start();
require 'db.php'; // file chứa kết nối DB

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Thêm User
if (isset($_POST['add'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);
    $stmt->execute();
    $stmt->close();
}

// Cập nhật quyền User
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $role, $id);
    $stmt->execute();
    $stmt->close();
}

// Xóa User
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Lấy danh sách User
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <button id="toggleDark">🌙 Dark Mode</button>
    <script src="darkmode.js"></script>


    <h2>Quản lý người dùng</h2>

    <form method="POST" class="user-form">
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <select name="role">
            <option value="sinhvien">Sinh viên</option>
            <option value="giangvien">Giảng viên</option>
            <option value="admin">Quản trị viên</option>
        </select>
        <button type="submit" name="add">Thêm người dùng</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Quyền</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <select name="role">
                        <option value="sinhvien" <?= $row['role']=='sinhvien'?'selected':'' ?>>Sinh viên</option>
                        <option value="giangvien" <?= $row['role']=='giangvien'?'selected':'' ?>>Giảng viên</option>
                        <option value="admin" <?= $row['role']=='admin'?'selected':'' ?>>Quản trị viên</option>
                    </select>
                    <button type="submit" name="update">Cập nhật</button>
                </form>
            </td>
            <td><a href="manage_users.php?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa người dùng này?');">Xóa</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p style="text-align:center;"><a href="admin_dashboard.php">⬅ Quay lại Trang quản trị</a></p>

    <script>
        const toggleBtn = document.getElementById("toggle-theme");
        const body = document.body;

        // Giữ trạng thái theme bằng localStorage
        if (localStorage.getItem("theme") === "dark") {
            body.classList.add("dark");
            toggleBtn.textContent = "☀ Light Mode";
        }

        toggleBtn.addEventListener("click", () => {
            body.classList.toggle("dark");
            if (body.classList.contains("dark")) {
                localStorage.setItem("theme", "dark");
                toggleBtn.textContent = "☀ Light Mode";
            } else {
                localStorage.setItem("theme", "light");
                toggleBtn.textContent = "🌙 Dark Mode";
            }
        });
    </script>
</body>
</html>
