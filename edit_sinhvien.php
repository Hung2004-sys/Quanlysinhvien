<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

$message = "";
$masinhvien = $_GET['masinhvien'] ?? 0;

// Lấy thông tin sinh viên
$stmt = $conn->prepare("SELECT * FROM sinhvien WHERE masinhvien=? LIMIT 1");
$stmt->bind_param("i", $masinhvien);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) die("Không tìm thấy sinh viên.");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ten = trim($_POST['ten'] ?? '');
    $tuoi = trim($_POST['tuoi'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nganh = trim($_POST['nganh'] ?? '');

    if (empty($ten) || empty($email)) {
        $message = "<p style='color:red;'>Vui lòng nhập Tên và Email!</p>";
    } else {
        // Kiểm tra email trùng với sinh viên khác
        $check = $conn->prepare("SELECT masinhvien FROM sinhvien WHERE email=? AND masinhvien<>? LIMIT 1");
        $check->bind_param("si", $email, $masinhvien);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $message = "<p style='color:red;'>Email này đã tồn tại!</p>";
        } else {
            $stmt = $conn->prepare("UPDATE sinhvien SET ten=?, tuoi=?, email=?, nganh=? WHERE masinhvien=?");
            $stmt->bind_param("sissi", $ten, $tuoi, $email, $nganh, $masinhvien);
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
<title>Sửa sinh viên</title>
<link rel="stylesheet" href="styles.css">
    <button id="toggleDark">🌙 Dark Mode</button>
    <script src="darkmode.js">
    <script src="darkmode.js"></script>
</head>
<body>
<div class="form-container">
<h2>Sửa sinh viên</h2>
<?= $message ?>
<form method="POST">
<label>Tên:</label>
<input type="text" name="ten" value="<?= htmlspecialchars($student['ten']) ?>" required>

<label>Tuổi:</label>
<input type="number" name="tuoi" value="<?= htmlspecialchars($student['tuoi']) ?>" required>

<label>Email:</label>
<input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

<label>Ngành:</label>
<input type="text" name="nganh" value="<?= htmlspecialchars($student['nganh']) ?>" required>

<button type="submit">Cập nhật</button>
</form>
</div>
</body>
</html>
