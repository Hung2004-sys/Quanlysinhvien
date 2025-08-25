<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monhoc = $_POST['monhoc'];
    $ngaybatdau = $_POST['ngaybatdau'];
    $ngayketthuc = $_POST['ngayketthuc'];
    $thu = $_POST['thu'];
    $gio_bat_dau = $_POST['giohoc'];
    $gio_ket_thuc = $_POST['gio_ket_thuc'];
    $giangvien = $_POST['giangvien'];

    $sql = "INSERT INTO thoikhoabieu (monhoc, ngaybatdau, ngayketthuc, thu, giohoc, gio_ket_thuc, giangvien) 
            VALUES ('$monhoc', '$ngaybatdau', '$ngayketthuc', '$thu', '$giohoc', '$gio_ket_thuc', '$giangvien')";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_schedule.php");
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm Thời khóa biểu</title>
  <link rel="stylesheet" href="styles.css">
<button id="toggleDark">🌙 Dark Mode</button>
 <script src="darkmode.js">
    function toggleTheme() {
        document.body.classList.toggle('dark-mode');
    }
</script>
</head>
<body>

<h2><center>➕ Thêm Thời Khóa Biểu</center></h2>

<form method="POST">
  <label>Môn học:</label>
  <input type="text" name="monhoc" required>

  <label>Ngày bắt đầu:</label>
  <input type="date" name="ngaybatdau" required>

  <label>Ngày kết thúc:</label>
  <input type="date" name="ngayketthuc" required>

  <label>Thứ:</label>
  <select name="thu" required>
    <option value="2">Thứ 2</option>
    <option value="3">Thứ 3</option>
    <option value="4">Thứ 4</option>
    <option value="5">Thứ 5</option>
    <option value="6">Thứ 6</option>
    <option value="7">Thứ 7</option>
    <option value="CN">Chủ nhật</option>
  </select>

  <label>Giờ bắt đầu:</label>
  <input type="time" name="giohoc" required>

  <label>Giờ kết thúc:</label>
  <input type="time" name="gio_ket_thuc" required>

  <label>Giảng viên:</label>
  <input type="text" name="giangvien" required>

  <button type="submit">✅ Lưu</button>
  <a href="manage_schedule.php" class="btn-cancel">❌ Hủy</a>
</form>

</body>
</html>
