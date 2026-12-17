<?php
include_once "../../../conn.php";

$stmt = $conn->prepare("SELECT a.*, b.size as size_name FROM tb_egg_production as a LEFT JOIN tb_egg_size as b ON a.egg_size_id = b.egg_size_id");
$stmt->execute();
$egg = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $conn->prepare("SELECT egg_size_id, size FROM tb_egg_size");
$stmt2->execute();
$sizes = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "egg" => $egg,
    "sizes" => $sizes
]);
?>