<?php
include_once "../../../conn.php";

$chicken_id = $_POST['chicken_id'];

$stmt = $conn->prepare("SELECT c.inventory_id, i.price FROM tb_chicken c LEFT JOIN tb_inventory i ON c.inventory_id = i.inventory_id WHERE c.chicken_id = ?");
$stmt->bindParam(1, $chicken_id);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data && $data['price']) {
    echo json_encode(["price" => $data['price']]);
} else {
    echo json_encode(["price" => null]);
}
?>