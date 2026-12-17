<?php
include_once("conn.php");

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? '',
    'success' => $_SESSION['register_success'] ?? ''
];
$active_form = $_SESSION['active_form'] ?? 'login';

unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['register_success'], $_SESSION['active_form']);

if (isset($_POST['register'])) {
    $lname = $_POST['last_name'];
    $fname = $_POST['first_name'];
    $email = $_POST['email'];
    $contact_no = $_POST['contact_no'];
    $address = $_POST['address'];
    $username = trim($_POST['username']);
    $password =($_POST['password']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("SELECT username FROM tb_users WHERE username = ?");
    $stmt->bindParam(1,$username);
    $stmt->execute();
    
    if ($stmt->fetch()) {
        $_SESSION['register_error'] = "Username already exists";
        $_SESSION['active_form'] = "register";
        header("Location: index.php");
        exit();
    }

    try {
        $conn->beginTransaction();
  
        $stmt1 = $conn->prepare("INSERT INTO tb_users (username, password, role) VALUES (?, ?, ?)");
        $stmt1->bindParam(1,$username);
        $stmt1->bindParam(2,$password);
        $stmt1->bindParam(3,$role);
        $stmt1->execute();
        
        $user_id = $conn->lastInsertId();

        $stmt2 = $conn->prepare("INSERT INTO tb_customers (last_name, first_name, email, contact_no, address, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->bindParam(1,$lname);
        $stmt2->bindParam(2,$fname);
        $stmt2->bindParam(3,$email);
        $stmt2->bindParam(4,$contact_no);
        $stmt2->bindParam(5,$address);
        $stmt2->bindParam(6,$user_id);
        $stmt2->execute();

        $conn->commit();
        $_SESSION['register_success'] = "Registration successful! Please login.";
        $_SESSION['active_form'] = "login";
        header("Location: index.php");
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['register_error'] = "Registration failed: " . $e->getMessage();
        $_SESSION['active_form'] = "register";
        header("Location: index.php");
    }
    exit();
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("
        SELECT u.user_id, u.username, u.password, u.role, c.email,c.first_name
        FROM tb_users u 
        LEFT JOIN tb_customers c ON u.user_id = c.user_id 
        WHERE u.username = ?
    ");

    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['email'] = $user['email'] ?? '';
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_success'] = "Login successful! Welcome " . $user['first_name'] . ".";

        if ($user['role'] === 'admin') {
            header("Location: ./admin/dashboard.php");
        } elseif ($user['role'] === 'staff') {
            header("Location: ./staff/dashboard.php");
        } elseif ($user['role'] === 'customer') {
            header("Location: ./customer/dashboard.php");
        } else {
            header("Location: ./index.php?error=invalid_role");
        }
        exit();


    } else {
        $_SESSION['login_error'] = "Invalid username or password";
        $_SESSION['active_form'] = "login";
        header("Location: ./index.php");
        exit();
    }
}

?>

