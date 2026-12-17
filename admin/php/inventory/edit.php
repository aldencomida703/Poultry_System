<?php
include_once "../../../conn.php";

$items = isset($_POST['item_type']) ? trim($_POST['item_type']) : '';
$egg_size_id = isset($_POST['egg_size_id']) ? $_POST['egg_size_id'] : null;
$quantity_available = isset($_POST['quantity_available']) ? (float)$_POST['quantity_available'] : 0;
$units = isset($_POST['unit']) ? $_POST['unit'] : 'pc';
$prices = isset($_POST['price']) ? (float)$_POST['price'] : 0;
$id = isset($_POST['inventory_id']) ? $_POST['inventory_id'] : null;
$breed = isset($_POST['breed']) ? trim($_POST['breed']) : 'Mixed';
$weightPerChicken = isset($_POST['weight_per_chicken']) ? (float)$_POST['weight_per_chicken'] : 1;

if ($egg_size_id == '' || $egg_size_id === 'null') {
    $egg_size_id = null;
}

try {
    $conn->beginTransaction();

    // If item is Chicken, ensure it has Block egg size
    if (strtolower($items) === 'chicken') {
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
        $units = 'kg';
    }

    // Update inventory
    $stmt = $conn->prepare("UPDATE tb_inventory SET item_type=?, egg_size_id=?, quantity_available=?, unit=?, price=? WHERE inventory_id=?");
    $stmt->bindParam(1, $items);
    $stmt->bindParam(2, $egg_size_id);
    $stmt->bindParam(3, $quantity_available);
    $stmt->bindParam(4, $units);
    $stmt->bindParam(5, $prices);
    $stmt->bindParam(6, $id);
    $stmt->execute();

    // If item is Chicken, update chicken table
    if (strtolower($items) === 'chicken') {
        // Check if chicken record exists
        $checkCh = $conn->prepare("SELECT chicken_id FROM tb_chicken WHERE inventory_id = ?");
        $checkCh->bindParam(1, $id);
        $checkCh->execute();
        $ch = $checkCh->fetch(PDO::FETCH_ASSOC);
        
        if ($ch) {
            // Update existing chicken record
            $updateCh = $conn->prepare("UPDATE tb_chicken SET breed = ?, weight_kg = ? WHERE inventory_id = ?");
            $updateCh->bindParam(1, $breed);
            $updateCh->bindParam(2, $weightPerChicken);
            $updateCh->bindParam(3, $id);
            $updateCh->execute();
        } else {
            // Create new chicken record
            $status = 'Sale';
            $stmtC = $conn->prepare("INSERT INTO tb_chicken (inventory_id, breed, weight_kg, status) VALUES(?, ?, ?, ?)");
            $stmtC->bindParam(1, $id);
            $stmtC->bindParam(2, $breed);
            $stmtC->bindParam(3, $weightPerChicken);
            $stmtC->bindParam(4, $status);
            $stmtC->execute();
        }
    }

    $conn->commit();
    echo json_encode(["status" => "success", "msg" => "Item updated successfully"]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["status" => "error", "msg" => "Update failed: " . $e->getMessage()]);
}
?>