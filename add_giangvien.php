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

// Xử lý thêm giảng viên
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $têngv = $_POST['têngv'] ?? '';
    $khoa = $_POST['khoa'] ?? '';
    $email = $_POST['email'] ?? '';
    $sdt = $_POST['sdt'] ?? '';

    if (empty($têngv) || empty($khoa) || empty($email) || empty($sdt)) {
        $message = "<p style='color:red;'>Vui lòng nhập đầy đủ thông tin!</p>";
    } else {
        // Kiểm tra email trùng
        $stmt = $conn->prepare("SELECT * FROM giangvien WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "<p style='color:red;'>Email này đã được sử dụng!</p>";
        } else {
            // Thêm giảng viên vào CSDL
            $stmt = $conn->prepare("INSERT INTO giangvien (têngv, khoa, email, sdt) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $têngv, $khoa, $email, $sdt);
            if ($stmt->execute()) {
                header("Location: manage_teachers.php"); // Chuyển hướng đến trang quản lý giảng viên
                exit();
            } else {
                $message = "<p style='color:red;'>Lỗi: " . $stmt->error . "</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm giảng viên</title>
    <link rel="stylesheet" href="styles.css">
    <button id="toggleDark">🌙 Dark Mode</button>
    <script src="darkmode.js">
   </script> 
</head>
<body>
<header class="header">
    <h1>➕ Thêm giảng viên</h1>
</header>

<main class="container">
    <?php if (isset($message)) echo $message; ?>

    <form method="POST">
        <label>Tên giảng viên:</label>
        <input type="text" name="têngv" required>

        <label>Khoa:</label>
        <input type="text" name="khoa" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Số điện thoại:</label>
        <input type="text" name="sdt" required>

        <button type="submit">Thêm</button>
    </form>
</main>
</body>
</html>
