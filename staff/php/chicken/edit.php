<?php
include_once "../../../conn.php";

$chickenbreed = $_POST['breed'];
$quantity = $_POST['quantity'];
$weight = $_POST['weight'];
$price = $_POST['price'];
$status = $_POST['status'];
$id = $_POST['chicken_id'];

$conn->beginTransaction();

$stmt1 = $conn->prepare("SELECT inventory_id, quantity, weight_kg FROM tb_chicken WHERE chicken_id=?");
$stmt1->bindParam(1, $id);
$stmt1->execute();
$data = $stmt1->fetch(PDO::FETCH_ASSOC);

$inv = $data['inventory_id'];
$old_qty = $data['quantity'];
$old_weight = $data['weight_kg'];

// Update chicken table (without price)
$stmt = $conn->prepare("UPDATE tb_chicken SET breed=?, quantity=?, weight_kg=?, status=? WHERE chicken_id=?");
$stmt->bindParam(1, $chickenbreed);
$stmt->bindParam(2, $quantity);
$stmt->bindParam(3, $weight);
$stmt->bindParam(4, $status);
$stmt->bindParam(5, $id);
$stmt->execute();

// Update inventory if status is Sale and inventory exists
if ($status === "Sale" && $inv) {
    $newTotalWeight = $quantity * $weight;
    $oldTotalWeight = $old_qty * $old_weight;
    $diff = $newTotalWeight - $oldTotalWeight;
    
    $stmt2 = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available + ?, price = ? WHERE inventory_id = ?");
    $stmt2->bindParam(1, $diff);
    $stmt2->bindParam(2, $price);
    $stmt2->bindParam(3, $inv);
    $stmt2->execute();
} elseif ($status === "Not Sale" && $inv) {
    // If status changed to Not Sale, remove from inventory
    $delInv = $conn->prepare("DELETE FROM tb_inventory WHERE inventory_id = ?");
    $delInv->bindParam(1, $inv);
    $delInv->execute();
    // Update chicken record to remove inventory_id
    $updateChicken = $conn->prepare("UPDATE tb_chicken SET inventory_id = NULL WHERE chicken_id = ?");
    $updateChicken->bindParam(1, $id);
    $updateChicken->execute();
} elseif ($status === "Sale" && !$inv) {
    // If status changed to Sale and no inventory exists, create new inventory
    $totalWeight = $quantity * $weight;
    $stmt3 = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price) VALUES ('Chicken', NULL, ?, 'kg', ?)");
    $stmt3->bindParam(1, $totalWeight);
    $stmt3->bindParam(2, $price);
    $stmt3->execute();
    $newInv = $conn->lastInsertId();
    
    $updateChicken = $conn->prepare("UPDATE tb_chicken SET inventory_id = ? WHERE chicken_id = ?");
    $updateChicken->bindParam(1, $newInv);
    $updateChicken->bindParam(2, $id);
    $updateChicken->execute();
}

$conn->commit();

echo json_encode(["status" => "success", "msg" => "Chicken updated successfully"]);
?>