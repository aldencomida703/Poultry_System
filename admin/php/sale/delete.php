<?php
include_once "../../../conn.php";

$id = $_POST['sale_id'];

// First, get all sale details to restore inventory
$getDetails = $conn->prepare("SELECT inventory_id, quantity FROM tb_sales_details WHERE sale_id = ?");
$getDetails->bindParam(1, $id);
$getDetails->execute();
$details = $getDetails->fetchAll(PDO::FETCH_ASSOC);

// Restore inventory quantities
foreach($details as $detail) {
    $restore = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available + ? WHERE inventory_id = ?");
    $restore->bindParam(1, $detail['quantity']);
    $restore->bindParam(2, $detail['inventory_id']);
    $restore->execute();
}

// Delete sale details
$deleteDetails = $conn->prepare("DELETE FROM tb_sales_details WHERE sale_id = ?");
$deleteDetails->bindParam(1, $id);
$deleteDetails->execute();

// Delete sale
$stmt = $conn->prepare("DELETE FROM tb_sales WHERE sale_id=?");
$stmt->bindParam(1, $id);
$stmt->execute();
?>