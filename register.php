<?php
session_start();
require 'db.php'; // kết nối DB

// Nếu đã đăng nhập thì chuyển về index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);
    $role = "sinhvien"; // mặc định khi đăng ký là sinh viên

    // Kiểm tra trùng mật khẩu
    if ($password !== $confirm) {
        $error = "❌ Mật khẩu nhập lại không khớp!";
    } else {
        // Kiểm tra trùng username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "❌ Tên đăng nhập đã tồn tại!";
        } else {
            // Thêm user mới
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hash, $role);

            if ($stmt->execute()) {
                $success = "✅ Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
            } else {
                $error = "❌ Có lỗi xảy ra, vui lòng thử lại.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="register-container">
    <form class="form-box" method="POST">
      <button id="toggleDark">🌙 Dark Mode</button>
      <script src="darkmode.js">
        <script src="darkmode.js"></script>
        <h2>Đăng ký tài khoản</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <input type="password" name="confirm" placeholder="Nhập lại mật khẩu" required>

        <button type="submit">Đăng ký</button>
        <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </form>
</div>
</body>
</html>
