<?php
include_once "../../../conn.php";

$breed = isset($_POST['breed']) ? $_POST['breed'] : 'Mixed';
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0; // Number of chickens
$weightPerChicken = isset($_POST['weight_per_chicken']) ? (float)$_POST['weight_per_chicken'] : 1;
$price = isset($_POST['price']) ? (float)$_POST['price'] : null;
$status = isset($_POST['status']) ? $_POST['status'] : 'Not Sale';
$id = isset($_POST['chicken_id']) ? $_POST['chicken_id'] : null;

try {
    $conn->beginTransaction();

    // Calculate total weight
    $new_total_weight = $quantity * $weightPerChicken;

    // Get current chicken data
    $stmt1 = $conn->prepare("SELECT inventory_id, weight_kg FROM tb_chicken WHERE chicken_id=?");
    $stmt1->bindParam(1, $id);
    $stmt1->execute();
    $data = $stmt1->fetch(PDO::FETCH_ASSOC);

    $inv = $data['inventory_id'];
    $old_weight_per_chicken = $data['weight_kg'];
    
    // Get current total weight from inventory
    $old_total_weight = 0;
    if ($inv) {
        $stmtInv = $conn->prepare("SELECT quantity_available FROM tb_inventory WHERE inventory_id = ?");
        $stmtInv->bindParam(1, $inv);
        $stmtInv->execute();
        $invData = $stmtInv->fetch(PDO::FETCH_ASSOC);
        $old_total_weight = $invData['quantity_available'];
    }

    // Update chicken table - store weight per chicken
    $stmt = $conn->prepare("UPDATE tb_chicken SET breed=?, weight_kg=?, status=? WHERE chicken_id=?");
    $stmt->bindParam(1, $breed);
    $stmt->bindParam(2, $weightPerChicken);
    $stmt->bindParam(3, $status);
    $stmt->bindParam(4, $id);
    $stmt->execute();

    // Handle inventory based on status
    if ($status === "Sale") {
        if ($inv) {
            // Update existing inventory
            // Calculate the difference in total weight
            $weight_diff = $new_total_weight - $old_total_weight;
            
            $stmt2 = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available + ?, price = ? WHERE inventory_id = ?");
            $stmt2->bindParam(1, $weight_diff);
            $stmt2->bindParam(2, $price);
            $stmt2->bindParam(3, $inv);
            $stmt2->execute();
            
            // If inventory becomes 0 or negative, delete it
            $checkInv = $conn->prepare("SELECT quantity_available FROM tb_inventory WHERE inventory_id = ?");
            $checkInv->bindParam(1, $inv);
            $checkInv->execute();
            $invData = $checkInv->fetch(PDO::FETCH_ASSOC);
            
            if ($invData['quantity_available'] <= 0) {
                $delInv = $conn->prepare("DELETE FROM tb_inventory WHERE inventory_id = ?");
                $delInv->bindParam(1, $inv);
                $delInv->execute();
                $inv = null;
                
                // Update chicken to remove inventory_id
                $updateChicken = $conn->prepare("UPDATE tb_chicken SET inventory_id = NULL WHERE chicken_id = ?");
                $updateChicken->bindParam(1, $id);
                $updateChicken->execute();
            }
        } else {
            // Create new inventory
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

            $stmt3 = $conn->prepare("INSERT INTO tb_inventory (item_type, egg_size_id, quantity_available, unit, price) VALUES ('Chicken', ?, ?, 'kg', ?)");
            $stmt3->bindParam(1, $blockId);
            $stmt3->bindParam(2, $new_total_weight);
            $stmt3->bindParam(3, $price);
            $stmt3->execute();
            $new_inv = $conn->lastInsertId();
            
            $updateChicken = $conn->prepare("UPDATE tb_chicken SET inventory_id = ? WHERE chicken_id = ?");
            $updateChicken->bindParam(1, $new_inv);
            $updateChicken->bindParam(2, $id);
            $updateChicken->execute();
        }
    } elseif ($status === "Not Sale" && $inv) {
        // Remove from inventory
        $delInv = $conn->prepare("DELETE FROM tb_inventory WHERE inventory_id = ?");
        $delInv->bindParam(1, $inv);
        $delInv->execute();
        
        $updateChicken = $conn->prepare("UPDATE tb_chicken SET inventory_id = NULL WHERE chicken_id = ?");
        $updateChicken->bindParam(1, $id);
        $updateChicken->execute();
    }

    $conn->commit();
    echo json_encode(["status" => "success", "msg" => "Chicken updated successfully. Inventory updated!"]); 
    
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["status" => "error", "msg" => "Update failed: " . $e->getMessage()]);
}
?>