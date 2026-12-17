<?php
include_once "../../../conn.php";

if ($_POST) {
    $customer_id = $_POST['customer_id'] ?? null;
    $lname       = trim($_POST['last_name'] ?? '');
    $fname       = trim($_POST['first_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $contact     = trim($_POST['contact_no'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $username    = trim($_POST['username'] ?? '');
    $password    = trim($_POST['password'] ?? '');

    if (!$customer_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid customer ID']);
        exit;
    }

    try {
        $conn->beginTransaction();

        // Update tb_customers table
        $stmt1 = $conn->prepare("
            UPDATE tb_customers 
            SET last_name = ?, first_name = ?, email = ?, contact_no = ?, address = ? 
            WHERE customer_id = ?
        ");
        $stmt1->execute([$lname, $fname, $email, $contact, $address, $customer_id]);

        // Get linked user_id
        $stmt2 = $conn->prepare("SELECT user_id FROM tb_customers WHERE customer_id = ?");
        $stmt2->execute([$customer_id]);
        $row = $stmt2->fetch(PDO::FETCH_ASSOC);
        $user_id = $row['user_id'] ?? null;

        // Update tb_users (username + password if provided)
        if ($user_id && $_SESSION['user_id'] == $user_id) {
            if (!empty($password)) {
                $stmt3 = $conn->prepare("UPDATE tb_users SET username = ?, password = ? WHERE user_id = ?");
                $stmt3->execute([$username, $password, $user_id]);
            } else {
                // Only update username
                $stmt3 = $conn->prepare("UPDATE tb_users SET username = ? WHERE user_id = ?");
                $stmt3->execute([$username, $user_id]);
            }
        }

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Account updated successfully']);

    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>