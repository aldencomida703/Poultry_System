<?php
include_once "../../../conn.php";
$id = $_POST['customer_id'];
$username = trim($_POST['username']);
$password = $_POST['password'];
$lname = $_POST['last_name'];
$fname = $_POST['first_name'];
$mail = $_POST['email'];
$contact = $_POST['contact_no'];
$addr = $_POST['address'];

// Fetch real user_id
$stmt_user = $conn->prepare("SELECT user_id FROM tb_customers WHERE customer_id = ?");
$stmt_user->bindParam(1, $id);
$stmt_user->execute();
$user_row = $stmt_user->fetch(PDO::FETCH_ASSOC);
$user_id = $user_row['user_id'];

$stmt1 = $conn->prepare("UPDATE tb_users set username=?, password=? WHERE user_id=?");
$stmt1->bindParam(1, $username);
$stmt1->bindParam(2, $password);
$stmt1->bindParam(3, $user_id);
$stmt1->execute();

$stmt = $conn->prepare("UPDATE tb_customers set last_name=?,first_name=?,email=?,contact_no=?,address=? WHERE customer_id=?");
$stmt->bindParam(1, $lname);
$stmt->bindParam(2, $fname);
$stmt->bindParam(3, $mail);
$stmt->bindParam(4, $contact);
$stmt->bindParam(5, $addr);
$stmt->bindParam(6, $id);
$stmt->execute();

echo "Customer updated successfully!";
?>