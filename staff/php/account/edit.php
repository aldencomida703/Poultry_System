<?php
include_once "../../../conn.php";

if ($_POST) {
    $staff_id = $_POST['staff_id'] ?? null;
    $lname    = trim($_POST['last_name'] ?? '');
    $fname    = trim($_POST['first_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $contact  = trim($_POST['contact_no'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$staff_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid staff ID']);
        exit;
    }

    try {
        $conn->beginTransaction();

        // 1. Update Staff Details
        $stmt1 = $conn->prepare("
            UPDATE tb_staff 
            SET last_name = ?, first_name = ?, email = ?, contact_no = ?, address = ? 
            WHERE staff_id = ?
        ");
        $stmt1->execute([$lname, $fname, $email, $contact, $address, $staff_id]);

        // 2. Get user_id
        $stmt2 = $conn->prepare("SELECT user_id FROM tb_staff WHERE staff_id = ?");
        $stmt2->execute([$staff_id]);
        $user = $stmt2->fetch(PDO::FETCH_ASSOC);
        $user_id = $user['user_id'] ?? null;

        // 3. Update User (username + password if provided)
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
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);

    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}
?>