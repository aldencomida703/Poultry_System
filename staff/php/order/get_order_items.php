<?php
include_once "../../../conn.php";

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id == 0) {
    echo json_encode([]);
    exit();
}

$stmt = $conn->prepare("SELECT 
    a.order_detail_id,
    a.order_id,
    a.inventory_id,
    b.item_type,
    c.size,
    a.quantity,
    b.unit,
    b.price as unit_price,
    a.subtotal
FROM tb_order_details as a 
LEFT JOIN tb_inventory as b ON b.inventory_id = a.inventory_id
LEFT JOIN tb_egg_size as c ON c.egg_size_id = b.egg_size_id
WHERE a.order_id = ?");

$stmt->bindParam(1, $order_id);
$stmt->execute();
$orderDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($orderDetails);
?>