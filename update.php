<?php
include 'db.php';

$id    = $_POST['id'];
$ma_sv = $_POST['ma_sv'];
$ten   = $_POST['ten'];
$tuoi  = $_POST['tuoi'];
$email = $_POST['email'];
$nganh = $_POST['nganh'];

$sql = "UPDATE sinhvien SET ma_sv='$ma_sv', ten='$ten', tuoi='$tuoi', email='$email', nganh='$nganh' WHERE id=$id";
$conn->query($sql);

header("Location: index.php");
exit();
?>
