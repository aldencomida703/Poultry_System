<?php
include_once "../../../conn.php";

$breed = isset($_POST['breed']) ? $_POST['breed'] : 'Mixed';
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0; // Number of chickens
$weightPerChicken = isset($_POST['weight_per_chicken']) ? (int)$_POST['weight_per_chicken'] : 0; // Weight per chicken
$price = isset($_POST['price']) ? (float)$_POST['price'] : null;
$status = isset($_POST['status']) ? $_POST['status'] : 'Not Sale';
$inv = null;

try {
    $conn->beginTransaction();

    // Calculate total weight in kg
    $totalWeight = $quantity * $weightPerChicken;

    if ($status === "Sale") {
        // Ensure 'Block' egg size exists
        $stmtBlock = $conn->prepare("SELECT egg_size_id FROM tb_egg_size WHERE size = 'Block' LIMIT 1");
        $stmtBlock->execute();
        $block = $stmtBlock->fetch(PDO::FETCH_ASSOC);
        if ($block) {
            $blockId = $block['egg_size_id'];
        } else {
            $stmtCreate = $conn->prepare("INSERT INTO tb_egg_size (size, description) VALUES ('Block', 'Block for chicken')");
            $stmtCreate->execute();
            $blockId = $conn->lastInsertId();
        }

        // Check if inventory row for Chicken exists with same price
        $check = $conn->prepare("SELECT inventory_id, quantity_available FROM tb_inventory WHERE item_type = 'Chicken' AND price = ? LIMIT 1");
        $check->bindParam(1, $price);
        $check->execute();
        $row = $check->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Add total weight to existing inventory
            $newQty = $row['quantity_available'] + $totalWeight;
            $update = $conn->prepare("UPDATE tb_inventory SET quantity_available = ? WHERE inventory_id = ?");
            $update->bindParam(1, $newQty);
            $update->bindParam(2, $row['inventory_id']);
            $update->execute();
            $inv = $row['inventory_id'];
        } else {
            // Create new inventory with total weight
            $stmt1 = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price) VALUES ('Chicken', ?, ?, 'kg', ?)");
            $stmt1->bindParam(1, $blockId);
            $stmt1->bindParam(2, $totalWeight);
            $stmt1->bindParam(3, $price);
            $stmt1->execute();
            $inv = $conn->lastInsertId();
        }
    }

    // Save to chicken table
    // weight_kg = weight per chicken (not total)
    $stmt = $conn->prepare("INSERT INTO tb_chicken(inventory_id, breed, weight_kg, status) VALUES(?, ?, ?, ?)");
    $stmt->bindParam(1, $inv);
    $stmt->bindParam(2, $breed);
    $stmt->bindParam(3, $weightPerChicken); // Store weight per chicken
    $stmt->bindParam(4, $status);
    $stmt->execute();

    $conn->commit();
    echo json_encode(["status" => "success", "msg" => "Chicken added successfully. Inventory updated!"]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["status" => "error", "msg" => "Error: " . $e->getMessage()]);
}
?>