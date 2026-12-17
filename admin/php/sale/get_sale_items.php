<?php
include_once "../../../conn.php";

$sale_id = isset($_GET['sale_id']) ? intval($_GET['sale_id']) : 0;

if ($sale_id == 0) {
    echo json_encode([]);
    exit();
}

$stmt = $conn->prepare("SELECT 
    sd.sale_detail_id,
    sd.sale_id,
    sd.inventory_id,
    i.item_type,
    es.size,
    sd.quantity,
    i.unit,
    i.price as unit_price,
    sd.subtotal
FROM tb_sales_details sd
LEFT JOIN tb_inventory i ON sd.inventory_id = i.inventory_id
LEFT JOIN tb_egg_size es ON i.egg_size_id = es.egg_size_id
WHERE sd.sale_id = ?");

$stmt->bindParam(1, $sale_id);
$stmt->execute();
$saleDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($saleDetails);
?>