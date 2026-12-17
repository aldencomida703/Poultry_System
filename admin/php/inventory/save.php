<?php
include_once "../../../conn.php";

$items = isset($_POST['item_type']) ? trim($_POST['item_type']) : '';
$egg_size_id = isset($_POST['egg_size_id']) ? $_POST['egg_size_id'] : null;
$current_qty = isset($_POST['quantity_available']) ? (float)$_POST['quantity_available'] : 0;
$units = "pc";
$prices = isset($_POST['price']) ? (float)$_POST['price'] : 0;
$breed = isset($_POST['breed']) ? trim($_POST['breed']) : 'Mixed';
$weightPerChicken = isset($_POST['weight_per_chicken']) ? (float)$_POST['weight_per_chicken'] : 1;

if ($egg_size_id == '') {
    $egg_size_id = null;
}

$itemLower = strtolower($items);

try {
    $conn->beginTransaction();

    if ($itemLower === 'chicken') {
        // Ensure 'Block' egg size exists
        $stmtBlock = $conn->prepare("SELECT egg_size_id FROM tb_egg_size WHERE size = 'Block' LIMIT 1");
        $stmtBlock->execute();
        $block = $stmtBlock->fetch(PDO::FETCH_ASSOC);
        
        if ($block) {
            $egg_size_id = $block['egg_size_id'];
        } else {
            $stmtIns = $conn->prepare("INSERT INTO tb_egg_size (size, description) VALUES ('Block', 'Block for chicken inventory')");
            $stmtIns->execute();
            $egg_size_id = $conn->lastInsertId();
        }

        // For chicken: quantity_available = total weight in kg
        // The user enters total kg (current_qty is total weight)
        $units = 'kg';
        $totalWeight = $current_qty;

        // Check if inventory exists for Chicken with same price
        $check = $conn->prepare("SELECT inventory_id, quantity_available FROM tb_inventory WHERE item_type = 'Chicken' AND price = ? LIMIT 1");
        $check->bindParam(1, $prices);
        $check->execute();
        $row = $check->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Update existing inventory quantity (total weight)
            $newQty = $row['quantity_available'] + $totalWeight;
            $update = $conn->prepare("UPDATE tb_inventory SET quantity_available = ? WHERE inventory_id = ?");
            $update->bindParam(1, $newQty);
            $update->bindParam(2, $row['inventory_id']);
            $update->execute();
            $invId = $row['inventory_id'];
            
            // Update the chicken record
            $updateChicken = $conn->prepare("UPDATE tb_chicken SET breed = ?, weight_kg = ? WHERE inventory_id = ?");
            $updateChicken->bindParam(1, $breed);
            $updateChicken->bindParam(2, $weightPerChicken);
            $updateChicken->bindParam(3, $invId);
            $updateChicken->execute();
            
            echo json_encode(["status" => "success", "msg" => "Chicken inventory updated"]);
        } else {
            // Insert new inventory record for chicken
            $stmt = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price) VALUES('Chicken', ?, ?, 'kg', ?)");
            $stmt->bindParam(1, $egg_size_id);
            $stmt->bindParam(2, $totalWeight);
            $stmt->bindParam(3, $prices);
            $stmt->execute();
            $invId = $conn->lastInsertId();
            
            // Create corresponding chicken record
            $status = 'Sale';
            $stmtC = $conn->prepare("INSERT INTO tb_chicken (inventory_id, breed, weight_kg, status) VALUES(?, ?, ?, ?)");
            $stmtC->bindParam(1, $invId);
            $stmtC->bindParam(2, $breed);
            $stmtC->bindParam(3, $weightPerChicken);
            $stmtC->bindParam(4, $status);
            $stmtC->execute();
            
            echo json_encode(["status" => "success", "msg" => "New chicken added to inventory and chicken table"]);
        }
        
        $conn->commit();
        exit;
    }

    // Handle Egg items
    if ($itemLower === 'egg' && $egg_size_id !== null) {
        // Check if inventory with same egg size and price exists
        $check = $conn->prepare("SELECT inventory_id, quantity_available FROM tb_inventory WHERE item_type = 'Egg' AND egg_size_id = ? AND price = ? LIMIT 1");
        $check->bindParam(1, $egg_size_id);
        $check->bindParam(2, $prices);
        $check->execute();
        $row = $check->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $newQty = $row['quantity_available'] + $current_qty;
            $update = $conn->prepare("UPDATE tb_inventory SET quantity_available = ? WHERE inventory_id = ?");
            $update->bindParam(1, $newQty);
            $update->bindParam(2, $row['inventory_id']);
            $update->execute();
            
            echo json_encode(["status" => "success", "msg" => "Egg quantity updated"]);
        } else {
            // Insert new egg inventory
            $stmt = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price) VALUES('Egg', ?, ?, 'pc', ?)");
            $stmt->bindParam(1, $egg_size_id);
            $stmt->bindParam(2, $current_qty);
            $stmt->bindParam(3, $prices);
            $stmt->execute();
            
            echo json_encode(["status" => "success", "msg" => "New egg inventory added"]);
        }
        
        $conn->commit();
        exit;
    }

    // Default fallback
    echo json_encode(["status" => "error", "msg" => "Invalid item type or missing data"]);
    $conn->rollBack();

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["status" => "error", "msg" => "Error: " . $e->getMessage()]);
}
?>