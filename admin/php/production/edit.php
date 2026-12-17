<?php
include_once "../../../conn.php";
$egg_size_id = $_POST['egg_size_id'];
$qty = $_POST['quantity'];
$date = $_POST['date_collected'];
$note = $_POST['note'];
$id = $_POST['egg_id'];


$conn->beginTransaction();
$stmt1 = $conn->prepare("SELECT quantity, egg_size_id FROM tb_egg_production WHERE egg_id = ?");
$stmt1->bindParam(1, $id);
$stmt1->execute();
$data = $stmt1->fetch(PDO::FETCH_ASSOC);

if ($data) {
    $old_qty = $data['quantity'];
    $old_egg_size_id= $data['egg_size_id'];

    $stmt = $conn->prepare("UPDATE tb_egg_production set egg_size_id=?,quantity=?,date_collected=?,note=? Where egg_id=?");
    $stmt->bindParam(1, $egg_size_id);
    $stmt->bindParam(2, $qty);
    $stmt->bindParam(3, $date);
    $stmt->bindParam(4, $note);
    $stmt->bindParam(5, $id);
    $stmt->execute();

    if ($old_egg_size_id == $egg_size_id) {
        $diff = $qty - $old_qty;
        $stmt2 = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available + ? WHERE egg_size_id = ?");
        $stmt2->bindParam(1,$diff);
        $stmt2->bindParam(2,$egg_size_id);
        $stmt2->execute();
    } else {
        $stmt3 = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available - ? WHERE egg_size_id = ?");
        $stmt3->bindParam(1,$old_qty);
        $stmt3->bindParam(2,$old_egg_size_id);
        $stmt3->execute();

        $stmt4 = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available + ? WHERE egg_size_id = ?");
        $stmt4->bindParam(1,$qty);
        $stmt4->bindParam(2,$egg_size_id);
        $stmt4->execute();
    }
}

$conn->commit();
?>