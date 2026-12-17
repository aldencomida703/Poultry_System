<?php
include_once "../../../conn.php";

$chicken_id = $_POST['chicken_id'];

$stmt = $conn->prepare("
    SELECT c.chicken_id, c.breed, c.weight_kg, c.status, 
           i.inventory_id, i.quantity_available, i.price 
    FROM tb_chicken c 
    LEFT JOIN tb_inventory i ON c.inventory_id = i.inventory_id 
    WHERE c.chicken_id = ?
");
$stmt->bindParam(1, $chicken_id);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data) {
    $quantity = $data['quantity_available'] ? ($data['quantity_available'] / $data['weight_kg']) : 0;
    echo json_encode([
        "quantity" => floor($quantity),
        "price" => $data['price']
    ]);
} else {
    echo json_encode(["quantity" => null, "price" => null]);
}
?>