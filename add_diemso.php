<?php
include 'db.php';

// Lấy danh sách sinh viên
$sv_sql = "SELECT masinhvien, ten FROM sinhvien";
$sv_result = $conn->query($sv_sql);

// Xử lý khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $masv    = $_POST['masinhvien'];
    $monhoc  = $_POST['monhoc'];
    $diemtp1 = $_POST['diemtp1'];
    $diemtp2 = $_POST['diemtp2'];
    $diemkt  = $_POST['diemkt'];
    $diemthi = $_POST['diemthi'];

    // Tính điểm tổng kết (20% + 20% + 20% + 40%)
    $diemtk = $diemtp1 * 0.2 + $diemtp2 * 0.2 + $diemkt * 0.2 + $diemthi * 0.4;

    $sql = "INSERT INTO diem (masinhvien, monhoc, diemtp1, diemtp2, diemkt, diemthi, diemtk)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssddddd", $masv, $monhoc, $diemtp1, $diemtp2, $diemkt, $diemthi, $diemtk);

    if ($stmt->execute()) {
        header("Location: manage_scores.php");
        exit;
    } else {
        echo "Lỗi thêm điểm: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm điểm sinh viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>➕ Nhập điểm sinh viên</h1>
        <div class="user-info">
            <a href="manage_scores.php">⬅️ Quay lại</a>
        </div>
    </header>

    <main class="container">
        <form method="post" class="form-box">
            <label>Chọn sinh viên:</label>
            <select name="masinhvien" required>
                <option value="">-- Chọn sinh viên --</option>
                <?php while ($row = $sv_result->fetch_assoc()): ?>
                    <option value="<?= $row['masinhvien'] ?>">
                        <?= htmlspecialchars($row['masinhvien'] . " - " . $row['ten']) ?>
                    </option>
                <?php endwhile; ?>
            </select><br>

            <label>Môn học:</label>
            <input type="text" name="monhoc" required><br>

            <label>Điểm TP1:</label>
            <input type="number" step="0.1" name="diemtp1" required><br>

            <label>Điểm TP2:</label>
            <input type="number" step="0.1" name="diemtp2" required><br>

            <label>Điểm KT:</label>
            <input type="number" step="0.1" name="diemkt" required><br>

            <label>Điểm Thi:</label>
            <input type="number" step="0.1" name="diemthi" required><br>

            <button type="submit">💾 Lưu điểm</button>
        </form>
    </main>
</body>
</html>
