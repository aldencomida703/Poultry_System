<?php
include_once "../../../conn.php";

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

header('Content-Type: application/json');

$stats = [
    'total_chickens' => 0,
    'active_chickens' => 0,
    'total_customers' => 0,
    'total_orders' => 0.0,
    'total_sales' => 0.0,
    'total_income' => 0.0,
    'pending_orders' => 0,
    'low_stock' => 0,
    'recent_sales' => [],
    'recent_orders' => []
];

try {

        // Total chickens / inventory
    $stmt = $conn->prepare("SELECT (SELECT COALESCE(SUM(quantity_available), 0)FROM tb_inventory WHERE item_type ='Chicken')+(SELECT COALESCE(SUM(quantity), 0)
                        FROM tb_chicken 
                        WHERE quantity > 0 
                        AND status = 'Not Sale') as total");
    $stmt->execute();
    $total_chickens = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Active inventory (non-zero stock)
    $stmt = $conn->prepare("SELECT COALESCE(SUM(quantity_available), 0) as active FROM tb_inventory WHERE quantity_available > 0 AND item_type = 'Chicken'");
    $stmt->execute();
    $active_chickens = $stmt->fetch(PDO::FETCH_ASSOC)['active'];

    // Total customers
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_customers");
    $stmt->execute();
    $total_customers = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Total orders/revenue from orders
    $stmt = $conn->prepare("SELECT COALESCE(SUM(total_amount), 0) as total FROM tb_order WHERE status != 'Cancelled' and status !='Pending'");
    $stmt->execute();
    $total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Total sales/revenue from sales
    $stmt = $conn->prepare("SELECT COALESCE(SUM(total_amount), 0) as total FROM tb_sales ");
    $stmt->execute();
    $total_sales = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Total income
    $stmt = $conn->prepare("SELECT (
            (SELECT COALESCE(SUM(total_amount), 0) FROM tb_order WHERE status != 'Cancelled') +
            (SELECT COALESCE(SUM(total_amount), 0) FROM tb_sales)
        ) as total");
    $stmt->execute();
    $total_income = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Pending orders
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_order WHERE status = 'Pending'");
    $stmt->execute();
    $pending_orders = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Low stock items
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tb_inventory WHERE quantity_available <= 20");
    $stmt->execute();
    $low_stock = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Recent orders (as sales)
    $stmt = $conn->prepare("SELECT  sale_id, sale_date , total_amount FROM tb_sales ORDER BY sale_date DESC LIMIT 5");
    $stmt->execute();
    $recent_sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent orders
    $stmt = $conn->prepare("SELECT order_id, order_date, total_amount, status FROM tb_order ORDER BY order_date DESC LIMIT 5");
    $stmt->execute();
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stats = [
        'total_chickens' => (int)$total_chickens,
        'active_chickens' => (int)$active_chickens,
        'total_customers' => (int)$total_customers,
        'total_orders' => (float)$total_orders,
        'total_sales' => (float)$total_sales,
        'total_income' => (float)$total_income,
        'pending_orders' => (int)$pending_orders,
        'low_stock' => (int)$low_stock,
        'recent_sales' => $recent_sales,
        'recent_orders' => $recent_orders
    ];

    echo json_encode($stats);
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
}
