<?php
require 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM diem WHERE id=$id");
header("Location: manage_scores.php");
exit;
