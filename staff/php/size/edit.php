<?php
include_once "../../../conn.php";
$size=$_POST['size'];
$des=$_POST['description'];
$id = $_POST['egg_size_id'];
$stmt=$conn->prepare("UPDATE tb_egg_size set size=?,description=? Where egg_size_id=?");
$stmt->bindParam(1,$size);
$stmt->bindParam(2,$des);
$stmt->bindParam(3,$id);
$stmt->execute();


?>