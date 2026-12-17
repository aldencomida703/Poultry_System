<?php
include_once "../../../conn.php";
$id = $_POST['staff_id'];
$username = $_POST['username'];
$password = $_POST['password'];
$lname = $_POST['last_name'];
$fname = $_POST['first_name'];
$mail = $_POST['email'];
$contact = $_POST['contact_no'];
$addr = $_POST['address'];

$stmt2 = $conn->prepare("SELECT user_id FROM tb_staff WHERE staff_id = ?");
$stmt2->bindParam(1, $id);
$stmt2->execute();
$user_row = $stmt2->fetch(PDO::FETCH_ASSOC);
$user_id = $user_row['user_id'];

$stmt1 = $conn->prepare("UPDATE tb_users set username=?, password=? WHERE user_id=?");
$stmt1->bindParam(1, $username);
$stmt1->bindParam(2, $password);
$stmt1->bindParam(3, $user_id);
$stmt1->execute();

$stmt = $conn->prepare("UPDATE tb_staff set last_name=?,first_name=?,email=?,contact_no=?,address=? WHERE staff_id=?");
$stmt->bindParam(1, $lname);
$stmt->bindParam(2, $fname);
$stmt->bindParam(3, $mail);
$stmt->bindParam(4, $contact);
$stmt->bindParam(5, $addr);
$stmt->bindParam(6, $id);
$stmt->execute();

echo "Staff updated successfully!";


?>
 