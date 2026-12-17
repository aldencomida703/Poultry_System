<?php
include_once "../../../conn.php";
$stmt=$conn->prepare("SELECT a.*,b.username,b.password FROM tb_staff as a left join tb_users as b on b.user_id=a.user_id");
$stmt->execute();
$staff=$stmt->fetchAll((PDO::FETCH_ASSOC));
echo json_encode($staff);


?>