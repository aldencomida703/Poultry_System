<?php
include_once "../../../conn.php";

$id = isset($_POST['inventory_id']) ? $_POST['inventory_id'] : null;

if (!$id) {
    echo json_encode(["status" => "error", "msg" => "No inventory ID provided"]);
    exit;
}

try {
    $conn->beginTransaction();

    // Check if this is a chicken inventory
    $check = $conn->prepare("SELECT item_type FROM tb_inventory WHERE inventory_id = ?");
    $check->bindParam(1, $id);
    $check->execute();
    $item = $check->fetch(PDO::FETCH_ASSOC);

    if ($item && strtolower($item['item_type']) === 'chicken') {
        // Delete from chicken table first (foreign key constraint)
        $delCh = $conn->prepare("DELETE FROM tb_chicken WHERE inventory_id = ?");
        $delCh->bindParam(1, $id);
        $delCh->execute();
    }

    // Delete from inventory
    $stmt = $conn->prepare("DELETE FROM tb_inventory WHERE inventory_id = ?");
    $stmt->bindParam(1, $id);
    $stmt->execute();

    $conn->commit();
    echo json_encode(["status" => "success", "msg" => "Item deleted successfully"]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["status" => "error", "msg" => "Delete failed: " . $e->getMessage()]);
}
?>