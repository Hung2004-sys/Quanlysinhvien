<?php
include 'db.php';

// Lấy id từ URL
if (!isset($_GET['id'])) {
    header("Location: manage_scores.php");
    exit;
}
$id = (int)$_GET['id'];

// Lấy dữ liệu điểm cần sửa
$sql = "SELECT d.*, sv.ten, sv.masinhvien 
        FROM diem d 
        JOIN sinhvien sv ON d.masinhvien = sv.masinhvien 
        WHERE d.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$score = $result->fetch_assoc();

if (!$score) {
    echo "Không tìm thấy bản ghi!";
    exit;
}

// Nếu submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $monhoc   = $_POST['monhoc'];
    $diemtp1  = $_POST['diemtp1'];
    $diemtp2  = $_POST['diemtp2'];
    $diemkt   = $_POST['diemkt'];
    $diemthi  = $_POST['diemthi'];

    // Tính điểm tổng kết (ví dụ: 20% TP1 + 20% TP2 + 20% KT + 40% Thi)
    $diemtk = $diemtp1 * 0.2 + $diemtp2 * 0.2 + $diemkt * 0.2 + $diemthi * 0.4;

    $sql = "UPDATE diem 
            SET monhoc=?, diemtp1=?, diemtp2=?, diemkt=?, diemthi=?, diemtk=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdddddi", $monhoc, $diemtp1, $diemtp2, $diemkt, $diemthi, $diemtk, $id);

    if ($stmt->execute()) {
        header("Location: manage_scores.php");
        exit;
    } else {
        echo "Lỗi cập nhật: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa điểm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>✏️ Sửa điểm sinh viên</h1>
        <div class="user-info">
            <a href="manage_scores.php">⬅️ Quay lại</a>
        </div>
    </header>

    <main class="container">
        <form method="post" class="form-box">
            <p><b>Mã SV:</b> <?= htmlspecialchars($score['masinhvien']) ?></p>
            <p><b>Tên SV:</b> <?= htmlspecialchars($score['ten']) ?></p>

            <label>Môn học:</label>
            <input type="text" name="monhoc" value="<?= htmlspecialchars($score['monhoc']) ?>" required><br>

            <label>Điểm TP1:</label>
            <input type="number" step="0.1" name="diemtp1" value="<?= $score['diemtp1'] ?>" required><br>

            <label>Điểm TP2:</label>
            <input type="number" step="0.1" name="diemtp2" value="<?= $score['diemtp2'] ?>" required><br>

            <label>Điểm KT:</label>
            <input type="number" step="0.1" name="diemkt" value="<?= $score['diemkt'] ?>" required><br>

            <label>Điểm Thi:</label>
            <input type="number" step="0.1" name="diemthi" value="<?= $score['diemthi'] ?>" required><br>

            <button type="submit">💾 Cập nhật</button>
        </form>
    </main>
</body>
</html>
