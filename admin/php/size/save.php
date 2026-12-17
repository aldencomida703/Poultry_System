<?php
include_once "../../../conn.php";

$sizes = $_POST['size'];
$prices = $_POST['price'];
$des = $_POST['description'];

$stmt = $conn->prepare("INSERT INTO tb_egg_size(size, description) VALUES(?, ?)");
$stmt->bindParam(1, $sizes);
$stmt->bindParam(2, $des);
$stmt->execute();

$egg_size_id = $conn->lastInsertId();

$stmt1 = $conn->prepare("INSERT INTO tb_inventory(item_type, egg_size_id, quantity_available, unit, price) VALUES('Egg', ?, 0, 'pc', ?)");
$stmt1->bindParam(1, $egg_size_id);
$stmt1->bindParam(2, $prices);
$stmt1->execute();

if ($stmt1) {
    echo json_encode(["msg" => "data saved"]);
} else {
    echo json_encode(["msg" => "error"]);
}
?>