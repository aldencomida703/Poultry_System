<?php
    include_once "../../../conn.php";

    $id = $_POST['egg_id'];
    $stmt = $conn->prepare("DELETE FROM tb_egg_production WHERE egg_id = ?");
    $stmt->bindParam(1, $id);
$stmt->execute();
?>