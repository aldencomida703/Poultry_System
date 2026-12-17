<?php
include_once "../../../conn.php";
$stmt=$conn->prepare("SELECT a.*,b.username,b.password FROM tb_customers as a left join tb_users as b on b.user_id=a.user_id ");
$stmt->execute();
$customer=$stmt->fetchAll((PDO::FETCH_ASSOC));
echo json_encode($customer);


?>