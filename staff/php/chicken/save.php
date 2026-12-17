<?php
include_once "../../../conn.php";

$breed = $_POST['breed'];
$quantity = $_POST['quantity'];
$weight = $_POST['weight'];
$price = $_POST['price'];
$status = $_POST['status'];
$inv = null;

if ($status === "Sale") {
    // Calculate total weight in kg (quantity * weight per chicken)
    $totalWeight = $quantity * $weight;
    
    $stmt1 = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price) VALUES ('Chicken', NULL, ?, 'kg', ?)");
    $stmt1->bindParam(1, $totalWeight);
    $stmt1->bindParam(2, $price);
    $stmt1->execute();
    $inv = $conn->lastInsertId();
}

// Save to chicken table (without price)
$stmt = $conn->prepare("INSERT INTO tb_chicken(inventory_id, breed, quantity, weight_kg, status) VALUES(?,?,?,?,?)");
$stmt->bindParam(1, $inv);
$stmt->bindParam(2, $breed);
$stmt->bindParam(3, $quantity);
$stmt->bindParam(4, $weight);
$stmt->bindParam(5, $status);
$stmt->execute();

if ($stmt) {
    echo json_encode(["status" => "success", "msg" => "Data saved"]);
} else {
    echo json_encode(["status" => "error", "msg" => "Error saving data"]);
}
?>