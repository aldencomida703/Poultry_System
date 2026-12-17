<?php
include_once "../../../conn.php";

$order_id = $_POST['order_id'];
$payment_status = isset($_POST['payment_status']) ? $_POST['payment_status'] : null;
$order_status = isset($_POST['order_status']) ? $_POST['order_status'] : null;

if ($payment_status !== null) {
    $stmt = $conn->prepare("UPDATE tb_order SET payment_status = ? WHERE order_id = ?");
    $stmt->bindParam(1, $payment_status);
    $stmt->bindParam(2, $order_id);
    $stmt->execute();
}

if ($order_status !== null) {
    $stmt = $conn->prepare("UPDATE tb_order SET status = ? WHERE order_id = ?");
    $stmt->bindParam(1, $order_status);
    $stmt->bindParam(2, $order_id);
    $stmt->execute();
}
?>