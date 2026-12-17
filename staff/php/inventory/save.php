<?php
include_once "../../../conn.php";

$items=$_POST['item_type'];
$egg_size_id = $_POST['egg_size_id'];
$current_qty =$_POST['quantity_available'];
$units="pc";
$prices=$_POST['price'];

if ($egg_size_id == '') {
    $egg_size_id = null;
}

if ($egg_size_id !== null) {
    $check = $conn->prepare("SELECT quantity_available, price FROM tb_inventory WHERE egg_size_id = ? AND price = ? LIMIT 1");
    $check->bindParam(1,$egg_size_id);
    $check->bindParam(2,$prices);
    $check->execute();
    $row = $check->fetch(PDO::FETCH_ASSOC);
    
    if ($row) {
        $qty = $row['quantity_available'] + $current_qty;
        
        $update = $conn->prepare("UPDATE tb_inventory SET quantity_available = ? WHERE egg_size_id = ? AND price = ?");
        $update->bindParam(1,$qty);
        $update->bindParam(2,$egg_size_id);
        $update->bindParam(3,$prices);
        $update->execute();
        
        if($update){
            echo json_encode(["msg"=>"quantity updated for same egg size and price"]);
        } else {
            echo json_encode(["msg"=>"error"]);
        }
        exit;
    }
}

if ($egg_size_id !== null) {
    $checkExisting = $conn->prepare("SELECT egg_size_id FROM tb_inventory WHERE egg_size_id = ? LIMIT 1");
    $checkExisting->bindParam(1,$egg_size_id);
    $checkExisting->execute();
    $existingRow = $checkExisting->fetch(PDO::FETCH_ASSOC);
    
    if ($existingRow) {
        $stmt=$conn->prepare("INSERT INTO tb_inventory (item_type,egg_size_id,quantity_available,unit,price) VALUES(?,?,?,?,?)");
        $stmt->bindParam(1,$items);
        $stmt->bindParam(2,$egg_size_id);
        $stmt->bindParam(3,$current_qty);
        $stmt->bindParam(4,$units);
        $stmt->bindParam(5,$prices);
        $stmt->execute();
        
        if($stmt){
            echo json_encode(["msg"=>"new price variant added for existing egg size"]);
        } else {
            echo json_encode(["msg"=>"error"]);
        }
        exit;
    }
}

$stmt=$conn->prepare("INSERT INTO tb_inventory (item_type,egg_size_id,quantity_available,unit,price) VALUES(?,?,?,?,?)");
$stmt->bindParam(1,$items);
$stmt->bindParam(2,$egg_size_id);
$stmt->bindParam(3,$current_qty);
$stmt->bindParam(4,$units);
$stmt->bindParam(5,$prices);
$stmt->execute();

if($stmt){
    echo json_encode(["msg"=>"new item saved"]);
} else {
    echo json_encode(["msg"=>"error"]);
}
?>