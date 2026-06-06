<?php
include 'config.php';
$stmt = $conn->prepare("INSERT INTO data (nama, email) VALUES (?, ?)");
$stmt->execute([$_POST['nama'], $_POST['email']]);
header("Location: Beranda.php");
?>
