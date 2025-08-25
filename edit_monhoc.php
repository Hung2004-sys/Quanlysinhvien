<?php
$conn = new mysqli("localhost", "root", "", "quanlysinhvien");
if ($conn->connect_error) die("Lỗi: " . $conn->connect_error);

// Kiểm tra tham số id
if (!isset($_GET['id'])) {
    die("Thiếu tham số id!");
}
$id = (int)$_GET['id'];

// Lấy dữ liệu môn học
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenmonhoc = $_POST['tenmonhoc'];
    $sotinchi = (int)$_POST['sotinchi'];

    $stmt = $conn->prepare("UPDATE monhoc SET tenmonhoc=?, sotinchi=? WHERE id=?");
    $stmt->bind_param("sii", $tenmonhoc, $sotinchi, $id);
    $stmt->execute();

    header("Location: manage_courses.php");
    exit;
}

$result = $conn->query("SELECT * FROM monhoc WHERE id = $id");
if ($result->num_rows == 0) {
    die("Không tìm thấy môn học!");
}
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa môn học</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>✏️ Sửa môn học</h2>
    <form method="post">
        <label>Tên môn học:</label><br>
        <input type="text" name="tenmonhoc" value="<?=htmlspecialchars($row['tenmonhoc'])?>" required><br><br>
        
        <label>Số tín chỉ:</label><br>
        <input type="number" name="sotinchi" value="<?=$row['sotinchi']?>" required><br><br>
        
        <button type="submit">💾 Lưu</button>
        <a href="manage_courses.php">⬅ Quay lại</a>
    </form>
</body>
</html>
