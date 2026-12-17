<?php
include_once '../../../conn.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['msg' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['msg' => 'Method not allowed']);
    exit;
}

$input = $_POST;
$cart_json = $input['cart'] ?? '';

if (empty($cart_json)) {
    echo json_encode(['msg' => 'Cart data is required']);
    exit;
}

$cart_array = json_decode($cart_json, true);

if (!is_array($cart_array) || count($cart_array) === 0) {
    echo json_encode(['msg' => 'Invalid cart data']);
    exit;
}

// Get customer_id for the logged-in user
$cust_stmt = $conn->prepare('
    SELECT c.customer_id 
    FROM tb_customers c 
    INNER JOIN tb_users u ON c.user_id = u.user_id 
    WHERE u.user_id = ? 
    LIMIT 1
');
$cust_stmt->execute([$_SESSION['user_id']]);
$customer_id = $cust_stmt->fetchColumn();

if (!$customer_id) {
    echo json_encode(['msg' => 'Customer account not found']);
    exit;
}

$order_date      = $input['order_date'] ?? date('Y-m-d');
$payment_method  = $input['payment_method'] ?? 'Cash';  // Get payment method from request
$payment_status  = 'Pending';
$status          = 'Pending';

$conn->beginTransaction();

try {
    // Insert main order
    $order_stmt = $conn->prepare('
        INSERT INTO tb_order (customer_id, order_date, total_amount, payment_method, payment_status, status)
        VALUES (?, ?, 0, ?, ?, ?)
    ');
    $order_stmt->execute([$customer_id, $order_date, $payment_method, $payment_status, $status]);
    $order_id = $conn->lastInsertId();

    $total_amount = 0;

    foreach ($cart_array as $item) {
        $inventory_id = (int)($item['id'] ?? 0);
        $quantity     = (int)($item['qty'] ?? 0);

        if ($inventory_id <= 0 || $quantity <= 0) continue;

        // Get product info
        $stock_stmt = $conn->prepare('SELECT price, quantity_available FROM tb_inventory WHERE inventory_id = ?');
        $stock_stmt->execute([$inventory_id]);
        $inv = $stock_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$inv) {
            throw new Exception("Product not found: ID " . $inventory_id);
        }

        if ((int)$inv['quantity_available'] < $quantity) {
            throw new Exception("Insufficient stock for product ID " . $inventory_id . 
                              ". Only " . $inv['quantity_available'] . " available.");
        }

        $unit_price = (float)$inv['price'];
        $subtotal   = $unit_price * $quantity;

        // Insert order detail
        $detail_stmt = $conn->prepare('
            INSERT INTO tb_order_details (order_id, inventory_id, quantity, unit_price, subtotal)
            VALUES (?, ?, ?, ?, ?)
        ');
        $detail_stmt->execute([$order_id, $inventory_id, $quantity, $unit_price, $subtotal]);

        // Reduce stock
        $inv_update = $conn->prepare('
            UPDATE tb_inventory 
            SET quantity_available = quantity_available - ? 
            WHERE inventory_id = ?
        ');
        $inv_update->execute([$quantity, $inventory_id]);

        $total_amount += $subtotal;
    }

    // Update total amount in tb_order
    $total_update = $conn->prepare('UPDATE tb_order SET total_amount = ? WHERE order_id = ?');
    $total_update->execute([$total_amount, $order_id]);

    $conn->commit();

    echo json_encode([
        'msg'          => 'Order placed successfully',
        'order_id'     => $order_id,
        'total_amount' => $total_amount
    ]);

} catch (Exception $e) {
    $conn->rollBack();
    http_response_code(400);
    echo json_encode(['msg' => $e->getMessage()]);
}
?>