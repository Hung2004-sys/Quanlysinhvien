<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM thoikhoabieu WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage_thoikhoabieu.php");
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
} else {
    echo "Không tìm thấy ID!";
}
?>
