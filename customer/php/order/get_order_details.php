<?php
include_once("../../../conn.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit;
}

// Get order_id from request
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid order ID"]);
    exit;
}

try {
    // Get customer ID from session
    $stmt_customer = $conn->prepare("
        SELECT c.customer_id
        FROM tb_customers c
        INNER JOIN tb_users u ON c.user_id = u.user_id
        WHERE u.user_id = ?
        LIMIT 1
    ");
    $stmt_customer->execute([$_SESSION['user_id']]);
    $customer = $stmt_customer->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        echo json_encode(["success" => false, "message" => "Customer not found"]);
        exit;
    }

    $customer_id = $customer['customer_id'];

    // Verify that the order belongs to this customer
    $stmt_verify = $conn->prepare("
        SELECT order_id FROM tb_order 
        WHERE order_id = ? AND customer_id = ?
    ");
    $stmt_verify->execute([$order_id, $customer_id]);

    if (!$stmt_verify->fetch()) {
        echo json_encode(["success" => false, "message" => "Order not found or access denied"]);
        exit;
    }

    // Fetch order details
    $stmt_order = $conn->prepare("
        SELECT 
            order_id,
            order_date,
            total_amount,
            payment_method,
            payment_status,
            status
        FROM tb_order
        WHERE order_id = ?
    ");
    $stmt_order->execute([$order_id]);
    $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(["success" => false, "message" => "Order details not found"]);
        exit;
    }

    // Fetch order items with inventory and egg size information
    $stmt_items = $conn->prepare("
        SELECT 
            a.order_detail_id,
            a.order_id,
            a.inventory_id,
            b.item_type,
            c.size,
            a.quantity,
            b.unit,
            a.unit_price,
            a.subtotal
        FROM tb_order_details as a 
        LEFT JOIN tb_inventory as b ON b.inventory_id = a.inventory_id
        LEFT JOIN tb_egg_size as c ON c.egg_size_id = b.egg_size_id
        WHERE a.order_id = ?
        ORDER BY a.order_detail_id
    ");
    $stmt_items->execute([$order_id]);
    $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

    // Return response
    echo json_encode([
        "success" => true,
        "order" => $order,
        "items" => $items
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Database error: " . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Error: " . $e->getMessage()
    ]);
}
?>