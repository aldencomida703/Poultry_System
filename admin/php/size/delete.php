<?php
    include_once "../../../conn.php";

    $id = $_POST['egg_size_id'];
    $stmt = $conn->prepare("DELETE FROM tb_egg_size WHERE egg_size_id = ?");
    $stmt->bindParam(1, $id);
$stmt->execute();
?>