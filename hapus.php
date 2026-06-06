<?php
include 'config.php';
$stmt = $conn->prepare("DELETE FROM data WHERE id=?");
$stmt->execute([$_GET['id']]);
header("Location: Beranda.php");
?>
