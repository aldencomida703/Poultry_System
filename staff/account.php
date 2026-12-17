<?php
include_once('../conn.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../../index.php");
    exit();
}
$stmt = $conn->prepare('SELECT a.last_name, a.first_name From tb_staff as a left join tb_users as b on a.user_id=b.user_id where b.user_id=? ');
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/bootstrap-icons.min.css">
    <title>My Account</title>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><img src="../images/logo.png" alt="PoultryPro"></div>
            <div class="user-info">
                <span class="user-name">PoultryPro</span>
                <span class="username"><?php echo htmlspecialchars(ucwords(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''))); ?></span>
                <span class="user-role">Staff</span>
            </div>
        </div>
        <h3>Poultry System</h3>
        <ul>
           <li><a href="dashboard.php"><i class="bi bi-window-dock"></i>Dashboard</a></li>
            <li><a href="inventory.php"><i class="bi bi-box-seam"></i>Inventory</a></li>
            <li><a href="sale.php"><i class="bi bi-bag"></i>Sale</a></li>
            <li><a href="order.php"><i class="bi bi-cart-check"></i>Order</a></li>
            <li><a href="chicken.php" ><i class="bi bi-feather"></i>Chicken</a></li>
            <li><a href="production.php"><i class="bi bi-clipboard2-data"></i></i>Egg Production</a></li>
            <li><a href="size.php"><i class="bi bi-egg"></i>Egg Size</a></li>
            <li><a href="customer.php"><i class="bi bi-person"></i>Customer</a></li>
            <li><a href="account.php" class="active"><i class="bi bi-person-circle"></i><span>Account</span></a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i><span>Log-Out</span></a></li>
        </ul>
    </div>
<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel">
    <form id="frm">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="editModalLabel">Edit Account</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_id">
                    <label>Last Name :</label>
                    <input type="text" id="edit_lname" placeholder="Last Name" class="form-control mb-2" required>
                    <label>First Name :</label>
                    <input type="text" id="edit_fname" placeholder="First Name" class="form-control mb-2" required>
                    <label>Email :</label>
                    <input type="email" id="edit_email" placeholder="Email" class="form-control mb-2" required>
                    <label>Contact No :</label>
                    <input type="text" id="edit_contact" placeholder="Contact No" class="form-control mb-2" required>
                    <label>Address :</label>
                    <input type="text" id="edit_address" placeholder="Address" class="form-control mb-2" required>
                    <label>Username :</label>
                    <input type="text" id="edit_username" placeholder="Username" class="form-control mb-2" required>
                    <label>Password :</label>
                    <input type="password" id="edit_password" placeholder="New Password (leave blank to keep current)" class="form-control mb-2">
                    <small class="text-muted">Leave password blank if you don't want to change it.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="updateBtn" class="btn btn-primary" onclick="updateStaff()">Update Account</button>
                </div>
            </div>
        </div>
    </form>
</div>

    <!-- Main Content -->
    <main>
        <div class="profile-card mt-4">
            <div class="profile-header-bar">
                <h1><i class="bi bi-person-circle"></i> My Account</h1>
            </div>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="account-card text-center">
                        <div class="profile-avatar mx-auto" id="profile-avatar">
                            <?php echo strtoupper(substr($profile['first_name'] ?? 'S', 0, 1)); ?>
                        </div>
                        <h4 class="mt-2 mb-1"><?php echo htmlspecialchars(ucwords(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''))); ?></h4>
                        <p class="text-muted mb-3">Staff</p>
                        <button id="editProfileBtn" class="btn btn-primary edit-profile-btn" onclick="editProfile()">
                            <i class="bi bi-pencil-square"></i> Edit Profile
                        </button>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="profile-display">
                        <h3 class="mb-4" style="color: #009563;"><i class="bi bi-person-lines-fill"></i> Personal Information</h3>
                        <div class="profile-item"><strong>Last Name:</strong> <span id="profile-lname"></span></div>
                        <div class="profile-item"><strong>First Name:</strong> <span id="profile-fname"></span></div>
                        <div class="profile-item"><strong>Email:</strong> <span id="profile-email"></span></div>
                        <div class="profile-item"><strong>Contact:</strong> <span id="profile-contact"></span></div>
                        <div class="profile-item"><strong>Address:</strong> <span id="profile-address"></span></div>
                        <div class="profile-item"><strong>Username:</strong> <span id="profile-username"></span></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="./js/jquery.js"></script>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="./js/account.js"></script>
</body>

</html>
