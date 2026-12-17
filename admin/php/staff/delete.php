<?php
include_once "../../../conn.php";

$id = $_POST['staff_id'];
$user = $_POST['user_id'];
$stmt = $conn->prepare("DELETE FROM tb_staff WHERE staff_id = ?");
$stmt->bindParam(1, $id);
$stmt->execute();
$stmt1 = $conn->prepare("DELETE FROM tb_users WHERE user_id = ?");
$stmt1->bindParam(1, $user);
$stmt1->execute();
?>