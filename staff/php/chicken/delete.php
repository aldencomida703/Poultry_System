<?php
include_once "../../../conn.php";

$id = $_POST['chicken_id'];
$stmt = $conn->prepare("DELETE FROM tb_chicken WHERE chicken_id=?");
$stmt->bindParam(1, $id);
$stmt->execute();
?>
