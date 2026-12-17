<?php

include_once "../../../conn.php";

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT c.*, u.username, u.password 
    FROM tb_customers as c 
    LEFT JOIN tb_users as u ON u.user_id = c.user_id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if ($customer) {
    echo json_encode($customer);
} else {
    echo json_encode(['error' => 'Customer not found']);
}
?>

