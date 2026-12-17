<?php
session_start();
include_once('conn.php');

// Handle login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please enter username and password";
        $_SESSION['active_form'] = "login";
        header("Location: index.php");
        exit();
    }

    $stmt = $conn->prepare("
        SELECT u.user_id, u.username, u.password, u.role, c.email, c.first_name
        FROM tb_users u 
        LEFT JOIN tb_customers c ON u.user_id = c.user_id 
        WHERE u.username = ?
    ");

    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['first_name'] = $user['first_name'] ?? $user['username'];
        $_SESSION['email'] = $user['email'] ?? '';
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_success'] = "Login successful! Welcome " . ($user['first_name'] ?? $user['username']) . ".";

        if ($user['role'] === 'admin') {
            header("Location: ./admin/dashboard.php");
        } elseif ($user['role'] === 'staff') {
            header("Location: ./staff/dashboard.php");
        } elseif ($user['role'] === 'customer') {
            header("Location: ./customer/dashboard.php");
        } else {
            $_SESSION['login_error'] = "Invalid user role";
            header("Location: index.php");
        }
        exit();

    } else {
        $_SESSION['login_error'] = "Invalid username or password";
        $_SESSION['active_form'] = "login";
        header("Location: index.php");
        exit();
    }
}

// Handle register
if (isset($_POST['register'])) {
    $lname = trim($_POST['last_name']);
    $fname = trim($_POST['first_name']);
    $email = trim($_POST['email']);
    $contact_no = trim($_POST['contact_no']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? 'customer';

    $errors = [];

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address format";
    }

    // Validate contact number
    $cleanContact = preg_replace('/[\s\-\(\)]/', '', $contact_no);
    
    if (!preg_match('/^(\+?63|0)[0-9]{10}$/', $cleanContact)) {
        $errors[] = "Invalid contact number. Please use Philippine format (e.g., 09123456789)";
    }

    if (!ctype_digit($cleanContact)) {
        $errors[] = "Contact number should contain only numbers";
    }

    if (strlen($cleanContact) < 10 || strlen($cleanContact) > 13) {
        $errors[] = "Contact number should be 10-13 digits";
    }

    // Check if username exists
    $stmt = $conn->prepare("SELECT username FROM tb_users WHERE username = ?");
    $stmt->bindParam(1, $username);
    $stmt->execute();
    
    if ($stmt->fetch()) {
        $errors[] = "Username already exists";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT email FROM tb_customers WHERE email = ?");
    $stmt->bindParam(1, $email);
    $stmt->execute();
    
    if ($stmt->fetch()) {
        $errors[] = "Email already registered";
    }

    // Check if contact number already exists
    $stmt = $conn->prepare("SELECT contact_no FROM tb_customers WHERE contact_no = ?");
    $stmt->bindParam(1, $contact_no);
    $stmt->execute();
    
    if ($stmt->fetch()) {
        $errors[] = "Contact number already registered";
    }

    if (!empty($errors)) {
        $_SESSION['register_error'] = implode("<br>", $errors);
        $_SESSION['active_form'] = "register";
        header("Location: index.php");
        exit();
    }

    try {
        $conn->beginTransaction();
  
        $stmt1 = $conn->prepare("INSERT INTO tb_users (username, password, role) VALUES (?, ?, ?)");
        $stmt1->bindParam(1, $username);
        $stmt1->bindParam(2, $password);
        $stmt1->bindParam(3, $role);
        $stmt1->execute();
        
        $user_id = $conn->lastInsertId();

        $stmt2 = $conn->prepare("INSERT INTO tb_customers (last_name, first_name, email, contact_no, address, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->bindParam(1, $lname);
        $stmt2->bindParam(2, $fname);
        $stmt2->bindParam(3, $email);
        $stmt2->bindParam(4, $contact_no);
        $stmt2->bindParam(5, $address);
        $stmt2->bindParam(6, $user_id);
        $stmt2->execute();

        $conn->commit();
        $_SESSION['register_success'] = "Registration successful! Please login.";
        $_SESSION['active_form'] = "login";
        header("Location: index.php");
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['register_error'] = "Registration failed: " . $e->getMessage();
        $_SESSION['active_form'] = "register";
        header("Location: index.php");
        exit();
    }
}

// Get the active form
if (isset($_GET['active'])) {
    $active_form = $_GET['active'];
} elseif (isset($_SESSION['active_form'])) {
    $active_form = $_SESSION['active_form'];
} else {
    $active_form = 'login';
}

$login_error = $_SESSION['login_error'] ?? '';
$register_error = $_SESSION['register_error'] ?? '';
$register_success = $_SESSION['register_success'] ?? '';
unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['register_success'], $_SESSION['active_form']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="./admin/css/bootstrap.css">
    <style>
        /* Your CSS styles here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fEF8E9;
            color: #333;
            min-height: 100vh;
            padding: 0;
        }

        header {
            background: linear-gradient(135deg, #F9E816 10%, #FFCC0F 80%);
            color: #009563;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #009563;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }

        .logo-img:hover {
            transform: scale(1.05) rotate(5deg);
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #009563, #00bb64);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: #009563;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .container {
            max-width: 450px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 100px;
        }

        .form-box {
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: none;
            margin: 50px auto;
            border: 2px solid rgba(0, 149, 99, 0.2);
        }

        .form-box.active {
            display: block;
        }

        h2 {
            color: #009563;
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 14px 16px;
            background: #fafbfc;
            border: 2px solid #00bb64;
            border-radius: 10px;
            font-size: 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #FFCC0F;
            box-shadow: 0 0 0 4px rgba(255, 204, 15, 0.2);
            background: white;
            transform: translateY(-2px);
        }

        ::placeholder {
            color: #888;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00bb64, #009563);
            border: none;
            border-radius: 10px;
            color: #fEF8E9;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 187, 100, 0.4);
        }

        p {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
        }

        p a {
            color: #009563;
            text-decoration: none;
            font-weight: 600;
        }

        p a:hover {
            text-decoration: underline;
            color: #00bb64;
        }

        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid #a7f3d0;
        }

        .input-error {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1) !important;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: -15px;
            margin-bottom: 15px;
            display: block;
        }

        @media (max-width: 768px) {
            .form-box {
                margin: 20px;
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <?php if ($register_success): ?>
        <script>
            alert("<?php echo addslashes($register_success); ?>");
        </script>
    <?php endif; ?>
    <header>
        <nav>
            <div class="logo">
                <div class="logo-img">
                    <img src="../system/images/logo.png" alt="PoultryPro"
                        style="width:100%; height:100%; border-radius: inherit; object-fit: cover;">
                </div>
                <span class="logo-text">PoultryPro System</span>
            </div>
            <ul class="nav-links">
                <li><a href="../index.php#home">Home</a></li>
                <li><a href="../index.php#features">Features</a></li>
                <li><a href="../index.php#benefits">Benefits</a></li>
                <li><a href="#" onclick="showForm('login-form')">Login</a></li>
                <li><a href="#" onclick="showForm('register-form')">Register</a></li>
            </ul>
        </nav>
    </header>
    <div class="container">
        <div class="form-box <?php echo ($active_form == 'login') ? 'active' : ''; ?>" id="login-form">
            <h2>🐔 Welcome to Poultry Management</h2>
            <form action="index.php" method="POST">
                <?php if ($login_error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
                <?php endif; ?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login 🔐</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register Here</a></p>
            </form>
        </div>
        <div class="form-box <?php echo ($active_form == 'register') ? 'active' : ''; ?>" id="register-form">
            <h2>📝 Customer Registration</h2>
            <form action="index.php" method="POST" id="registerForm" onsubmit="return validateRegisterForm()">
                <?php if ($register_error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($register_error); ?></div>
                <?php endif; ?>
                
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="text" name="first_name" placeholder="First Name" required>
                
                <input type="email" name="email" id="reg_email" placeholder="Email" required>
                <span class="field-error" id="email_error"></span>
                
                <input type="tel" name="contact_no" id="reg_contact" placeholder="Contact Number (e.g., 09123456789)" required>
                <span class="field-error" id="contact_error"></span>
                
                <input type="text" name="address" placeholder="Address" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password (min 6 characters)" required>
                <input type="hidden" name="role" value="customer">
                
                <button type="submit" name="register">Register 🐓</button>
                <p>Already registered? <a href="#" onclick="showForm('login-form')">Login Here</a></p>
            </form>
        </div>
    </div>

    <script>
        function showForm(formId) {
            document.querySelectorAll('.form-box').forEach(f => f.classList.remove('active'));
            document.getElementById(formId).classList.add('active');
        }

        function validateRegisterForm() {
            let isValid = true;
            
            // Validate Email
            let email = document.getElementById('reg_email').value;
            let emailError = document.getElementById('email_error');
            let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            
            if (!emailPattern.test(email)) {
                emailError.textContent = 'Please enter a valid email address (e.g., user@example.com)';
                document.getElementById('reg_email').classList.add('input-error');
                isValid = false;
            } else {
                emailError.textContent = '';
                document.getElementById('reg_email').classList.remove('input-error');
            }
            
            // Validate Contact Number
            let contact = document.getElementById('reg_contact').value;
            let contactError = document.getElementById('contact_error');
            let cleanContact = contact.replace(/[\s\-\(\)]/g, '');
            let contactPattern = /^(\+?63|0)[0-9]{10}$/;
            
            if (!contactPattern.test(cleanContact) || cleanContact.length < 10) {
                contactError.textContent = 'Please enter a valid Philippine number (e.g., 09123456789)';
                document.getElementById('reg_contact').classList.add('input-error');
                isValid = false;
            } else {
                contactError.textContent = '';
                document.getElementById('reg_contact').classList.remove('input-error');
            }
            
            return isValid;
        }

        // Real-time validation
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('reg_email').addEventListener('blur', function() {
                let email = this.value;
                let emailError = document.getElementById('email_error');
                let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                
                if (email && !emailPattern.test(email)) {
                    emailError.textContent = 'Please enter a valid email address';
                    this.classList.add('input-error');
                } else {
                    emailError.textContent = '';
                    this.classList.remove('input-error');
                }
            });

            document.getElementById('reg_contact').addEventListener('blur', function() {
                let contact = this.value;
                let contactError = document.getElementById('contact_error');
                let cleanContact = contact.replace(/[\s\-\(\)]/g, '');
                let contactPattern = /^(\+?63|0)[0-9]{10}$/;
                
                if (contact && (!contactPattern.test(cleanContact) || cleanContact.length < 10)) {
                    contactError.textContent = 'Please enter a valid Philippine number (e.g., 09123456789)';
                    this.classList.add('input-error');
                } else {
                    contactError.textContent = '';
                    this.classList.remove('input-error');
                }
            });

            document.getElementById('reg_contact').addEventListener('input', function() {
                // Only allow numbers and +
                let cleaned = this.value.replace(/[^0-9+]/g, '');
                if (cleaned.length > 13) {
                    cleaned = cleaned.slice(0, 13);
                }
                this.value = cleaned;
            });
        });
    </script>
</body>

</html>