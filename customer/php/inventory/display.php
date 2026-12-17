<?php
include_once "../../../conn.php";
$stmt=$conn->prepare("SELECT a.*,b.size,c.weight_kg
FROM tb_inventory as a LEFT JOIN tb_egg_size as b on b.egg_size_id=a.egg_size_id
LEFT JOIN tb_chicken as c ON c.inventory_id = a.inventory_id
");
$stmt->execute();
$inventory=$stmt->fetchAll((PDO::FETCH_ASSOC));

$stmt2 = $conn->prepare("SELECT egg_size_id, size FROM tb_egg_size");
$stmt2->execute();
$sizes = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "inventory" => $inventory,
    "sizes" => $sizes
]);
?>