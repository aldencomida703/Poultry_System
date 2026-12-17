<?php
include_once "../../../conn.php";
$lname = $_POST['last_name'];
$fname = $_POST['first_name'];
$mail = $_POST['email'];
$contact = $_POST['contact_no'];
$addr = $_POST['address'];
$username = trim($_POST['username']);
$password = ($_POST['password']);
$role = $_POST['role'];

$stmt1 = $conn->prepare("INSERT INTO tb_users (username, password, role) VALUES (?, ?, ?)");
$stmt1->bindParam(1, $username);
$stmt1->bindParam(2, $password);
$stmt1->bindParam(3, $role);
$stmt1->execute();

$user_id = $conn->lastInsertId();

$stmt = $conn->prepare("INSERT INTO tb_customers(last_name,first_name,email,contact_no,address,user_id) VALUES(?,?,?,?,?,?)");
$stmt->bindParam(1, $lname);
$stmt->bindParam(2, $fname);
$stmt->bindParam(3, $mail);
$stmt->bindParam(4, $contact);
$stmt->bindParam(5, $addr);
$stmt->bindParam(6,$user_id);
$stmt->execute();
if ($stmt) {
    echo json_encode(["msg" => "data saved"]);
} else {
    echo json_encode(["msg" => "error"]);
}

?>
