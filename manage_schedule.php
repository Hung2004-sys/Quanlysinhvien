<?php
include 'db.php'; // Kết nối CSDL

$sql = "SELECT * FROM thoikhoabieu ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý Thời khóa biểu</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <!-- Nút Dark Mode -->
  <button id="toggleDark">🌙 Dark Mode</button>
<script>
  const toggleBtn = document.getElementById("toggleDark");
  toggleBtn.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");
  });
</script>
  <h2>📅 Danh sách Thời khóa biểu</h2>
  <div style="text-align:left; margin:10px 0;">
    <a href="add_thoikhoabieu.php" class="btn add">➕ Thêm lịch học</a>
</div>

    <tr>
      <th>ID</th>
      <th>Môn học</th>
      <th>Ngày bắt đầu</th>
      <th>Ngày kết thúc</th>
      <th>Thứ</th>
      <th>Giờ học</th>
      <th>Giờ kết thúc</th>
      <th>Giảng viên</th>
      <th>Thao tác</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['monhoc'] ?></td>
        <td><?= $row['ngaybatdau'] ?></td>
        <td><?= $row['ngayketthuc'] ?></td>
        <td><?= $row['thu'] ?></td>
        <td><?= $row['giohoc'] ?></td>
        <td><?= $row['gio_ket_thuc'] ?></td>
        <td><?= $row['giangvien'] ?></td>
        <td>
          <a href="edit_thoikhoabieu.php?id=<?= $row['id'] ?>">✏️ Sửa</a> |
          <a href="delete_thoikhoabieu.php?id=<?= $row['id'] ?>" onclick="return confirm('Xóa lịch này?')">🗑️ Xóa</a>
          <a  onclick="return confirm('Bạn có chắc muốn xóa không?')">🗑️ Xóa</a>
</td>
        </td>
      </tr>
    <?php } ?>

  </table>

</body>
</html>
