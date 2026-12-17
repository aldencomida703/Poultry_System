<?php
include_once "../../../conn.php";
$stmt=$conn->prepare("SELECT * FROM tb_sales");
$stmt->execute();
$sale=$stmt->fetchAll((PDO::FETCH_ASSOC));
echo json_encode($sale);


?>