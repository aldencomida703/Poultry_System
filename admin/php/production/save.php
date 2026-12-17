<?php
include_once "../../../conn.php";
$egg_size_id = $_POST['egg_size_id'];
$qty = $_POST['quantity'];
$dates = date('Y-m-d');
$notes = $_POST['note'];

$conn->beginTransaction();

$stmt = $conn->prepare("INSERT INTO tb_egg_production (egg_size_id,quantity,date_collected,note) VALUES(?,?,?,?)");
$stmt->bindParam(1, $egg_size_id);
$stmt->bindParam(2, $qty);
$stmt->bindParam(3, $dates);
$stmt->bindParam(4, $notes);
$stmt->execute();

$check = $conn->prepare("SELECT inventory_id FROM tb_inventory Where egg_size_id=? LIMIT 1");
$check->bindParam(1, $egg_size_id);
$check->execute();
if ($check->rowCount() > 0) {
    $stmt2 = $conn->prepare("UPDATE tb_inventory SET quantity_available=quantity_available+? where egg_size_id=?");
    $stmt2->bindParam(1, $qty);
    $stmt2->bindParam(2, $egg_size_id);
    $stmt2->execute();
} else {
    $stmt3 = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price)VALUES ('Egg', ?, ?, 'pc', 0)");
    $stmt3->bindParam(1, $egg_size_id);
    $stmt3->bindParam(2, $qty);
    $stmt3->execute();
}
$conn->commit();
if ($stmt) {
    echo json_encode(["msg" => "data saved"]);
} else {
    echo json_encode(["msg" => "error"]);
}


?>
