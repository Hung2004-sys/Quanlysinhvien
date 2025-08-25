<?php
$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Lỗi: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenmonhoc = $_POST['tenmonhoc'];
    $sotinchi = (int)$_POST['sotinchi'];

    $stmt = $conn->prepare("INSERT INTO monhoc (tenmonhoc, sotinchi) VALUES (?, ?)");
    $stmt->bind_param("si", $tenmonhoc, $sotinchi);
    $stmt->execute();

    header("Location: manage_courses.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm môn học</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>➕ Thêm môn học</h2>
    <form method="post">
        <label>Tên môn học:</label><br>
        <input type="text" name="tenmonhoc" required><br><br>
        
        <label>Số tín chỉ:</label><br>
        <input type="number" name="sotinchi" min="1" required><br><br>
        
        <button type="submit">✅ Thêm</button>
        <a href="manage_courses.php">⬅ Quay lại</a>
    </form>
</body>
</html>
