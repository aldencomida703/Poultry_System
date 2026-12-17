<?php
include_once "../../../conn.php";
$date=$_POST['sale_date'];
$payment=$_POST['payment_method'];
$id=$_POST['sale_id'];
$stmt=$conn->prepare("UPDATE tb_sales set sale_date=?,payment_method=?
Where sale_id=?");
$stmt->bindParam(1,$date);
$stmt->bindParam(2,$payment);
$stmt->bindParam(3,$id);
$stmt->execute();

?>