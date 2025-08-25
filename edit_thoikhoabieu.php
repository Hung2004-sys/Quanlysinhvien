<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM thoikhoabieu WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monhoc = $_POST['monhoc'];
    $ngaybatdau = $_POST['ngaybatdau'];
    $ngayketthuc = $_POST['ngayketthuc'];
    $thu = $_POST['thu'];
    $gio_bat_dau = $_POST['gio_bat_dau'];
    $gio_ket_thuc = $_POST['gio_ket_thuc'];
    $giangvien = $_POST['giangvien'];

    $sql = "UPDATE thoikhoabieu SET monhoc='$monhoc', ngaybatdau='$ngaybatdau', ngayketthuc='$ngayketthuc', 
            thu='$thu', gio_bat_dau='$gio_bat_dau', gio_ket_thuc='$gio_ket_thuc', giangvien='$giangvien' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_thoikhoabieu.php");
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
  <title>Sửa Thời khóa biểu</title>
  <link rel="stylesheet" href="styles.css">
  <script>
  const toggleBtn = document.getElementById("toggleDark");
  toggleBtn.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");
  });
</script>
</head>
<body>

<h2>✏️ Sửa Thời Khóa Biểu</h2>

<form method="POST">
  <label>Môn học:</label>
  <input type="text" name="monhoc" value="<?= $row['monhoc'] ?>" required>

  <label>Ngày bắt đầu:</label>
  <input type="date" name="ngaybatdau" value="<?= $row['ngaybatdau'] ?>" required>

  <label>Ngày kết thúc:</label>
  <input type="date" name="ngayketthuc" value="<?= $row['ngayketthuc'] ?>" required>

  <label>Thứ:</label>
  <select name="thu" required>
    <option value="2" <?= $row['thu']=="2"?"selected":"" ?>>Thứ 2</option>
    <option value="3" <?= $row['thu']=="3"?"selected":"" ?>>Thứ 3</option>
    <option value="4" <?= $row['thu']=="4"?"selected":"" ?>>Thứ 4</option>
    <option value="5" <?= $row['thu']=="5"?"selected":"" ?>>Thứ 5</option>
    <option value="6" <?= $row['thu']=="6"?"selected":"" ?>>Thứ 6</option>
    <option value="7" <?= $row['thu']=="7"?"selected":"" ?>>Thứ 7</optio
