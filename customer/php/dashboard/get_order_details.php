<?php
include_once "../../../conn.php";

// Ensure session is active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Validate customer login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['error' => 'Not logged in as customer']);
    exit;
}

// Check if order_id is provided
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    echo json_encode(['error' => 'Order ID is required']);
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// Get customer record
$stmt_customer = $conn->prepare("
    SELECT customer_id FROM tb_customers WHERE user_id = ?
    LIMIT 1
");
$stmt_customer->execute([$user_id]);
$customer = $stmt_customer->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo json_encode(['error' => 'Customer record not found']);
    exit;
}

$customer_id = $customer['customer_id'];

try {
    // Get order details and verify it belongs to this customer
    $stmt = $conn->prepare("
        SELECT 
            order_id, 
            order_date, 
            total_amount, 
            status, 
            payment_status, 
            payment_method
        FROM tb_order 
        WHERE order_id = ? AND customer_id = ?
        LIMIT 1
    ");
    $stmt->execute([$order_id, $customer_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        echo json_encode(['error' => 'Order not found or access denied']);
        exit;
    }
    
    // Get order items
    $stmt = $conn->prepare("
        SELECT 
            d.order_detail_id,
            d.quantity,
            d.unit_price,
            d.subtotal,
            b.item_type,
            b.unit,
            s.size
        FROM tb_order_details d
        LEFT JOIN tb_inventory b ON b.inventory_id = d.inventory_id
        LEFT JOIN tb_egg_size s ON s.egg_size_id = b.egg_size_id
        WHERE d.order_id = ?
        ORDER BY d.order_detail_id ASC
    ");
    $stmt->execute([$order_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $items
    ]);
    
} catch (Exception $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>