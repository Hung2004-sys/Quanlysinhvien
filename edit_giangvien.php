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

// Kiểm tra xem 'id' có được truyền qua URL không
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Truy vấn để lấy thông tin giảng viên theo id
    $sql = "SELECT * FROM giangvien WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Kiểm tra xem có giảng viên với id này không
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        die("Giảng viên không tồn tại!");
    }
} else {
    die("Không có id giảng viên!");
}

// Xử lý khi người dùng cập nhật thông tin giảng viên
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $têngv = $_POST['têngv'] ?? '';
    $khoa = $_POST['khoa'] ?? '';
    $email = $_POST['email'] ?? '';
    $sdt = $_POST['sdt'] ?? '';

    if (empty($têngv) || empty($khoa) || empty($email) || empty($sdt)) {
        $message = "<p style='color:red;'>Vui lòng nhập đầy đủ thông tin!</p>";
    } else {
        // Cập nhật thông tin giảng viên
        $stmt = $conn->prepare("UPDATE giangvien SET têngv=?, khoa=?, email=?, sdt=? WHERE id=?");
        $stmt->bind_param("ssssi", $têngv, $khoa, $email, $sdt, $id);

        if ($stmt->execute()) {
            header("Location: manage_teachers.php");
            exit();
        } else {
            $message = "<p style='color:red;'>Lỗi: " . $stmt->error . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa giảng viên</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="header">
    <h1>✏️ Sửa giảng viên</h1>
</header>

<main class="container">
    <?php if (isset($message)) echo $message; ?>

    <form method="POST">
        <label>Tên giảng viên:</label>
        <input type="text" name="têngv" value="<?= htmlspecialchars($row['têngv']) ?>" required>

        <label>Khoa:</label>
        <input type="text" name="khoa" value="<?= htmlspecialchars($row['khoa']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>

        <label>Số điện thoại:</label>
        <input type="text" name="sdt" value="<?= htmlspecialchars($row['sdt']) ?>" required>

        <button type="submit">Cập nhật</button>
    </form>
</main>
</body>
</html>
