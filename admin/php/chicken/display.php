<?php
include_once "../../../conn.php";

$stmt = $conn->prepare("
    SELECT c.chicken_id, c.breed, c.weight_kg, c.status, 
           i.inventory_id, i.quantity_available as total_weight_kg, i.price 
    FROM tb_chicken c 
    LEFT JOIN tb_inventory i ON c.inventory_id = i.inventory_id
    ORDER BY c.chicken_id DESC
");
$stmt->execute();
$chicken = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($chicken as &$row) {
    // weight_kg = weight per chicken
    // quantity = number of chickens
    if ($row['status'] === 'Sale' && $row['weight_kg'] > 0 && $row['total_weight_kg'] > 0) {
        // Calculate quantity from total weight / weight per chicken
        $row['quantity'] = floor($row['total_weight_kg'] / $row['weight_kg']);
    } else {
        $row['quantity'] = 0;
        $row['price'] = null;
    }
    // Remove total_weight from output
    unset($row['total_weight_kg']);
}

echo json_encode($chicken);
?>