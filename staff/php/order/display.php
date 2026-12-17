<?php
include_once "../../../conn.php";
$stmt=$conn->prepare("SELECT a.order_id,a.customer_id, b.last_name,b.first_name,a.order_date,a.total_amount,a.payment_method,a.payment_status,a.status
FROM tb_order as a left join tb_customers as b on b.customer_id = a.customer_id
");
$stmt->execute();
$order=$stmt->fetchAll((PDO::FETCH_ASSOC));

$stmt2=$conn->prepare("SELECT customer_id,last_name,first_name FROM tb_customers");
$stmt2->execute();
$customer=$stmt2->fetchAll(PDO::FETCH_ASSOC);
echo json_encode([
    "order"=>$order,
    "customer"=>$customer
]);


?>