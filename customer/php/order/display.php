<?php
include_once "../../../conn.php";

header('Content-Type: application/json');

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(["order" => [], "customer" => []]);
    exit;
}

// Fetch Customer ID based on User Session
$stmt_customer = $conn->prepare("
    SELECT c.customer_id, c.last_name, c.first_name
    FROM tb_customers c
    INNER JOIN tb_users u ON c.user_id = u.user_id
    WHERE u.user_id = ?
    LIMIT 1
");
$stmt_customer->execute([$_SESSION['user_id']]);
$customer = $stmt_customer->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo json_encode(["order" => [], "customer" => []]);
    exit;
}

$customer_id = $customer['customer_id'];

// Fetch all orders for this specific customer
$stmt = $conn->prepare("
    SELECT
        a.order_id,
        a.order_date,
        a.total_amount,
        a.payment_method,
        a.payment_status,
        a.status
    FROM tb_order AS a
    WHERE a.customer_id = ?
    ORDER BY a.order_date DESC, a.order_id DESC
");
$stmt->execute([$customer_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return JSON response
echo json_encode([
    "order" => $orders,
    "customer" => [$customer]
]);
?>