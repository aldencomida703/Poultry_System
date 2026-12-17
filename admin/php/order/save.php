<?php
include_once "../../../conn.php";
$customer_id = $_POST['customer_id'];
$date=date('Y-m-d');
$amount=0;
$method=$_POST['payment_method'];
$pstatus=$_POST['payment_status'];
$status="Pending";
$stmt=$conn->prepare("INSERT INTO tb_order(customer_id,order_date,total_amount,payment_method,payment_status,status) VALUES(?,?,?,?,?,?)");
$stmt->bindParam(1,$customer_id);
$stmt->bindparam(2,$date);
$stmt->bindparam(3,$amount);
$stmt->bindparam(4,$method);
$stmt->bindparam(5,$pstatus);
$stmt->bindparam(6,$status);
$stmt->execute();
if($stmt){
    echo json_encode(["msg"=>"data saved"]);

}else{echo json_encode(["msg"=>"error"]);
}


?>
