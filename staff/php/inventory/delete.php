<?php
include_once "../../../conn.php";

$id = $_POST['inventory_id'];
$stmt = $conn->prepare("DELETE FROM tb_inventory WHERE inventory_id = ?");
$stmt->bindParam(1, $id);
$stmt->execute();



?>