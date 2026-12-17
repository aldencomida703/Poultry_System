<?php
include_once "../../../conn.php";
    
    $id = $_POST['customer_id'];
    $stmt = $conn->prepare("DELETE FROM tb_customers WHERE customer_id = ?");
    $stmt->bindParam(1, $id);
$stmt->execute();
?>
