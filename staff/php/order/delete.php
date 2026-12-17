<?php
include_once "../../../conn.php";

$id = $_POST['order_id'];
$stmt = $conn->prepare("DELETE FROM tb_order WHERE order_id=?");
$stmt->bindParam(1, $id);
$stmt->execute();
?>
