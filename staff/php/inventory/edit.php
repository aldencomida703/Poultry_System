<?php
include_once "../../../conn.php";
$items=$_POST['item_type'];
$egg_size_id = $_POST['egg_size_id'];
$quantity_available=$_POST['quantity_available'];
$units=$_POST['unit'];
$prices=$_POST['price'];
$id = $_POST['inventory_id'];

if ($egg_size_id == '') {
    $egg_size_id = null;
}

$stmt=$conn->prepare("UPDATE tb_inventory set item_type=?,egg_size_id=?,quantity_available=?, unit=?,price=? Where inventory_id=?");
$stmt->bindParam(1,$items);
$stmt->bindParam(2,$egg_size_id);
$stmt->bindParam(3,$quantity_available);
$stmt->bindParam(4,$units);
$stmt->bindParam(5,$prices);
$stmt->bindParam(6,$id);
$stmt->execute();

?>