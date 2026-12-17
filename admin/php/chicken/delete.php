<?php
include_once "../../../conn.php";

$id = isset($_POST['chicken_id']) ? $_POST['chicken_id'] : null;

if (!$id) {
    echo json_encode(["status" => "error", "msg" => "No chicken ID provided"]);
    exit;
}

try {
    $conn->beginTransaction();
    
    // Get inventory_id before deleting
    $stmt = $conn->prepare("SELECT inventory_id FROM tb_chicken WHERE chicken_id=?");
    $stmt->bindParam(1, $id);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Delete from inventory if exists
    if ($data && $data['inventory_id']) {
        $delInv = $conn->prepare("DELETE FROM tb_inventory WHERE inventory_id = ?");
        $delInv->bindParam(1, $data['inventory_id']);
        $delInv->execute();
    }
    
    // Delete from chicken table
    $stmt2 = $conn->prepare("DELETE FROM tb_chicken WHERE chicken_id=?");
    $stmt2->bindParam(1, $id);
    $stmt2->execute();
    
    $conn->commit();
    echo json_encode(["status" => "success", "msg" => "Chicken and inventory deleted successfully"]);
    
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["status" => "error", "msg" => "Delete failed: " . $e->getMessage()]);
}
?>