<?php
include_once "../../../conn.php";
$stmt = $conn->prepare("SELECT chicken_id, breed, quantity, weight_kg, status FROM tb_chicken");
$stmt->execute();
$chicken = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($chicken);
?>