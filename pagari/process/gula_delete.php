<?php
include "../inc/config.php";
include "../inc/auth.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

if ($id) {
  mysqli_query(
    $conn,
    "DELETE FROM blood_sugar
     WHERE id = $id AND user_id = $user_id"
  );
}

header("Location: ../gula_input.php");
exit;
