<?php
include_once "../../../conn.php";

// Ensure session is active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Validate customer login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode([
        'error' => 'Not logged in as customer',
        'my_total_orders' => 0,
        'my_pending_orders' => 0,
        'my_total_spent' => 0.0,
        'my_delivered_orders' => 0,
        'my_cancelled_orders' => 0,
        'available_products' => 0,
        'recent_orders' => [],
        'recent_order_details' => []
    ]);
    exit;
}

// Enable error reporting for debugging
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$user_id = $_SESSION['user_id'];

// Get customer record
$stmt_customer = $conn->prepare("
    SELECT c.customer_id, c.last_name, c.first_name, c.email, c.contact_no, c.address
    FROM tb_customers c
    INNER JOIN tb_users u ON c.user_id = u.user_id
    WHERE u.user_id = ?
    LIMIT 1
");
$stmt_customer->execute([$user_id]);
$customer = $stmt_customer->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo json_encode([
        'error' => 'Customer record not found for user_id: ' . $user_id,
        'my_total_orders' => 0,
        'my_pending_orders' => 0,
        'my_total_spent' => 0.0,
        'my_delivered_orders' => 0,
        'my_cancelled_orders' => 0,
        'available_products' => 0,
        'recent_orders' => [],
        'recent_order_details' => []
    ]);
    exit;
}

$customer_id = $customer['customer_id'];

$stats = [
    'my_total_orders' => 0,
    'my_pending_orders' => 0,
    'my_total_spent' => 0.0,
    'my_delivered_orders' => 0,
    'my_cancelled_orders' => 0,
    'available_products' => 0,
    'recent_orders' => [],
    'recent_order_details' => [],
    'profile' => [
        'first_name' => $customer['first_name'] ?? '',
        'last_name' => $customer['last_name'] ?? '',
        'email' => $customer['email'] ?? '',
        'contact_no' => $customer['contact_no'] ?? '',
        'address' => $customer['address'] ?? ''
    ]
];

try {
    // My total orders
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_order WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    $stats['my_total_orders'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // My pending orders
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_order WHERE customer_id = ? AND status = 'Pending'");
    $stmt->execute([$customer_id]);
    $stats['my_pending_orders'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // FIXED: My total spent (DELIVERED orders only)
    $stmt = $conn->prepare("SELECT COALESCE(SUM(total_amount), 0) as total FROM tb_order WHERE customer_id = ? AND status = 'Delivered'");
    $stmt->execute([$customer_id]);
    $stats['my_total_spent'] = (float)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // My delivered orders
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_order WHERE customer_id = ? AND status = 'Delivered'");
    $stmt->execute([$customer_id]);
    $stats['my_delivered_orders'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // My cancelled orders
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_order WHERE customer_id = ? AND status = 'Cancelled'");
    $stmt->execute([$customer_id]);
    $stats['my_cancelled_orders'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Available products in stock
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_inventory WHERE quantity_available > 0");
    $stmt->execute();
    $stats['available_products'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // My recent orders with their items (combined - last 5 orders)
    $stmt = $conn->prepare("
        SELECT 
            o.order_id, 
            o.order_date, 
            o.total_amount, 
            o.status, 
            o.payment_status, 
            o.payment_method,
            GROUP_CONCAT(
                CONCAT(
                    COALESCE(b.item_type, 'Unknown'),
                    ' (x', d.quantity, ')'
                ) SEPARATOR ', '
            ) as items_summary
        FROM tb_order o
        LEFT JOIN tb_order_details d ON d.order_id = o.order_id
        LEFT JOIN tb_inventory b ON b.inventory_id = d.inventory_id
        WHERE o.customer_id = ?
        GROUP BY o.order_id, o.order_date, o.total_amount, o.status, o.payment_status, o.payment_method
        ORDER BY o.order_date DESC, o.order_id DESC
        LIMIT 5
    ");
    $stmt->execute([$customer_id]);
    $stats['recent_orders'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($stats);

} catch (Exception $e) {
    echo json_encode([
        'error' => 'Database error: ' . $e->getMessage(),
        'my_total_orders' => 0,
        'my_pending_orders' => 0,
        'my_total_spent' => 0.0,
        'my_delivered_orders' => 0,
        'my_cancelled_orders' => 0,
        'available_products' => 0,
        'recent_orders' => [],
        'recent_order_details' => []
    ]);
}
?>