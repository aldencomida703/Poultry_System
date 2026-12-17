<?php
include_once "../../../conn.php";
$stmt=$conn->prepare("SELECT * FROM tb_egg_size");
$stmt->execute();
$size=$stmt->fetchALL((PDO::FETCH_ASSOC));
echo json_encode($size);

?>