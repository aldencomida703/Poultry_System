<?php
include_once "../../../conn.php";

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
header('Content-Type: application/json');

// Get sale details
if (isset($_GET['sale_id'])) {
    $sale_id = intval($_GET['sale_id']);
    
    if ($sale_id == 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid sale ID']);
        exit();
    }
    
    try {
        // Get sale info
        $stmt = $conn->prepare("SELECT sale_id, sale_date, total_amount, payment_method FROM tb_sales WHERE sale_id = :sale_id");
        $stmt->execute([':sale_id' => $sale_id]);
        $sale = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get sale items - using your actual table structure
        $stmt = $conn->prepare("SELECT 
            sd.sale_detail_id,
            sd.sale_id,
            sd.inventory_id,
            i.item_type,
            es.size,
            sd.quantity,
            i.unit,
            i.price as unit_price,
            sd.subtotal
        FROM tb_sales_details sd
        LEFT JOIN tb_inventory i ON sd.inventory_id = i.inventory_id
        LEFT JOIN tb_egg_size es ON i.egg_size_id = es.egg_size_id
        WHERE sd.sale_id = :sale_id");
        
        $stmt->execute([':sale_id' => $sale_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'sale' => $sale,
            'items' => $items
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit();
}

// Get order details
if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    
    if ($order_id == 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid order ID']);
        exit();
    }
    
    try {
        // Get order info with customer
        $stmt = $conn->prepare("
            SELECT o.order_id, o.order_date, o.total_amount, o.payment_method, o.payment_status, o.status,
                   CONCAT(COALESCE(c.last_name, ''), ', ', COALESCE(c.first_name, 'Guest')) as customer_name
            FROM tb_order o
            LEFT JOIN tb_customers c ON o.customer_id = c.customer_id
            WHERE o.order_id = :order_id
        ");
        $stmt->execute([':order_id' => $order_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$order) {
            $order = [
                'order_id' => $order_id,
                'order_date' => 'N/A',
                'total_amount' => 0,
                'payment_method' => 'N/A',
                'payment_status' => 'N/A',
                'status' => 'N/A',
                'customer_name' => 'Guest Customer'
            ];
        }
        
        // Get order items - using your actual table structure
        $stmt = $conn->prepare("SELECT 
            a.order_detail_id,
            a.order_id,
            a.inventory_id,
            b.item_type,
            c.size,
            a.quantity,
            b.unit,
            b.price as unit_price,
            a.subtotal
        FROM tb_order_details as a 
        LEFT JOIN tb_inventory as b ON b.inventory_id = a.inventory_id
        LEFT JOIN tb_egg_size as c ON c.egg_size_id = b.egg_size_id
        WHERE a.order_id = :order_id");
        
        $stmt->execute([':order_id' => $order_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'order' => $order,
            'items' => $items
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit();
}

// If no valid parameter
echo json_encode(['success' => false, 'error' => 'Invalid request']);
?>