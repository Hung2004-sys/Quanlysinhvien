<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $masinhvien = trim($_POST['masinhvien'] ?? '');
    $ten = trim($_POST['ten'] ?? '');
    $tuoi = trim($_POST['tuoi'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nganh = trim($_POST['nganh'] ?? '');

    if (empty($masinhvien) || empty($ten) || empty($email)) {
        $message = "<p style='color:red;'>Vui lòng nhập Mã SV, Tên và Email!</p>";
    } else {
        // Kiểm tra email hoặc mã sinh viên trùng
        $check = $conn->prepare("SELECT masinhvien FROM sinhvien WHERE masinhvien=? OR email=? LIMIT 1");
        $check->bind_param("is", $masinhvien, $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $message = "<p style='color:red;'>Mã sinh viên hoặc Email đã tồn tại!</p>";
        } else {
            $stmt = $conn->prepare("INSERT INTO sinhvien (masinhvien, ten, tuoi, email, nganh) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isiss", $masinhvien, $ten, $tuoi, $email, $nganh);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                $message = "<p style='color:red;'>Lỗi: " . htmlspecialchars($stmt->error) . "</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm sinh viên</title>
<link rel="stylesheet" href="styles.css">
<button id="toggleDark">🌙 Dark Mode</button>
<script src="darkmode.js">
<script src="darkmode.js"></script>
</head>
<body>
<div class="form-container">
<h2>Thêm sinh viên</h2>
<?= $message ?>
<form method="POST">
<label>Mã sinh viên:</label>
<input type="number" name="masinhvien" required>

<label>Tên:</label>
<input type="text" name="ten" required>

<label>Tuổi:</label>
<input type="number" name="tuoi" required>

<label>Email:</label>
<input type="email" name="email" required>

<label>Ngành:</label>
<input type="text" name="nganh" required>

<button type="submit">Thêm</button>
</form>
</div>
</body>
</html>
