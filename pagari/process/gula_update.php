<?php
include "../inc/config.php";
include "../inc/auth.php";

$user_id = $_SESSION['user_id'];

$id     = $_POST['id'] ?? null;
$nilai  = $_POST['nilai'] ?? null;
$tanggal = $_POST['tanggal'] ?? null;

if (!$id || !$nilai || !$tanggal) {
  header("Location: ../gula_input.php");
  exit;
}

mysqli_query(
  $conn,
  "UPDATE blood_sugar
   SET nilai = '$nilai', tanggal = '$tanggal'
   WHERE id = $id AND user_id = $user_id"
);

header("Location: ../gula_input.php");
exit;
