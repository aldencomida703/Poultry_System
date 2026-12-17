<?php
include_once "../../../conn.php";

header('Content-Type: application/json');

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

if (!isset($_POST['order_id'])) {
    echo json_encode(["success" => false, "message" => "Order ID required"]);
    exit;
}

$order_id = (int)$_POST['order_id'];

// Get customer_id from session
$stmt = $conn->prepare("
    SELECT c.customer_id 
    FROM tb_customers c 
    INNER JOIN tb_users u ON c.user_id = u.user_id 
    WHERE u.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo json_encode(["success" => false, "message" => "Customer not found"]);
    exit;
}

$customer_id = $customer['customer_id'];

// Verify the order belongs to this customer and is still Pending
$stmt = $conn->prepare("
    SELECT status 
    FROM tb_order 
    WHERE order_id = ? AND customer_id = ?
");
$stmt->execute([$order_id, $customer_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo json_encode(["success" => false, "message" => "Order not found or access denied"]);
    exit;
}

if (strtolower($order['status']) !== 'pending') {
    echo json_encode(["success" => false, "message" => "Only pending orders can be cancelled"]);
    exit;
}

// === Start Transaction ===
$conn->beginTransaction();

try {
    // 1. Update order status to Cancelled
    $stmt = $conn->prepare("
        UPDATE tb_order 
        SET status = 'Cancelled' 
        WHERE order_id = ? AND customer_id = ?
    ");
    $stmt->execute([$order_id, $customer_id]);

    // 2. Check if order_details has inventory_id column
    $stmt = $conn->prepare("SHOW COLUMNS FROM tb_order_details LIKE 'inventory_id'");
    $stmt->execute();
    $hasInventoryId = $stmt->fetch();
    
    // 3. Restore inventory if inventory_id exists
    if ($hasInventoryId) {
        $stmt = $conn->prepare("
            SELECT inventory_id, quantity 
            FROM tb_order_details 
            WHERE order_id = ?
        ");
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($items) > 0) {
            foreach ($items as $item) {
                if ($item['inventory_id']) {
                    $stmt = $conn->prepare("
                        UPDATE tb_inventory 
                        SET quantity_available = quantity_available + ? 
                        WHERE inventory_id = ?
                    ");
                    $stmt->execute([$item['quantity'], $item['inventory_id']]);
                }
            }
        }
    }

    $conn->commit();

    echo json_encode([
        "success" => true, 
        "message" => "Order cancelled successfully."
    ]);

} catch (Exception $e) {
    $conn->rollBack();
    
    error_log("Order Cancel Error (Order #$order_id): " . $e->getMessage());

    echo json_encode([
        "success" => false, 
        "message" => "Failed to cancel order.",
        "debug"   => $e->getMessage()
    ]);
}
?>