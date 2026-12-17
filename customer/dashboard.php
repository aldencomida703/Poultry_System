<?php
include_once('../conn.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../../index.php");
    exit();
}
$stmt = $conn->prepare('SELECT a.last_name, a.first_name, a.email, a.contact_no, a.address From tb_customers as a left join tb_users as b on a.user_id=b.user_id where b.user_id=? ');
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap-icons.min.css">
    <?php if (isset($_SESSION['login_success'])): ?>
    <script>
        alert("<?php echo addslashes($_SESSION['login_success']); ?>");
        <?php unset($_SESSION['login_success']); ?>
    </script>
    <?php endif; ?>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><img src="../images/logo.png" alt="PoultryPro"></div>
            <div class="user-info">
                <span class="user-name">PoultryPro</span>
                <span class="username"><?php echo htmlspecialchars(ucwords(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''))); ?></span>
                <span class="user-role">Customer</span>
            </div>
        </div>
        <h3>Poultry System</h3>
        <ul>
            <li><a href="dashboard.php" class="active"><i class="bi bi-window-dock"></i><span>Dashboard</span></a></li>
            <li><a href="inventory.php"><i class="bi bi-box-seam"></i><span>Products</span></a></li>
            <li><a href="order.php"><i class="bi bi-ui-checks"></i><span>Orders</span></a></li>

            <li><a href="account.php"><i class="bi bi-person-circle"></i><span>Account</span></a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i><span>Log-Out</span></a></li>
        </ul>
    </div>

    <main>
        <div class="container-fluid mt-4">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h2><i class="bi bi-emoji-smile"></i> Welcome back, <?php echo htmlspecialchars(ucwords($profile['first_name'] ?? 'Customer')); ?>!</h2>
                <p>Track your orders and explore fresh poultry products.</p>
            </div>

            <!-- Quick Actions -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <a href="inventory.php" class="text-decoration-none">
                        <div class="d-flex align-items-center p-4 rounded-4" style="background: linear-gradient(135deg, #009563, #00bb64); box-shadow: 0 8px 32px rgba(0,149,99,0.25); color: white;">
                            <div class="fs-1 me-4"><i class="bi bi-shop-window"></i></div>
                            <div>
                                <h4 class="mb-1 fw-bold">Browse Products</h4>
                                <p class="mb-0 opacity-75">Shop fresh poultry & eggs now</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="order.php" class="text-decoration-none">
                        <div class="d-flex align-items-center p-4 rounded-4" style="background: linear-gradient(135deg, #FFCC0F, #F9E816); box-shadow: 0 8px 32px rgba(249,232,22,0.3); color: #333;">
                            <div class="fs-1 me-4"><i class="bi bi-cart-check"></i></div>
                            <div>
                                <h4 class="mb-1 fw-bold">My Orders</h4>
                                <p class="mb-0 opacity-75">View and track your orders</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- My Stats Cards -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-cart"></i></div>
                    <div class="stat-number" id="my-total-orders">0</div>
                    <div class="stat-label">My Total Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stat-number" id="my-pending-orders">0</div>
                    <div class="stat-label">Pending Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="stat-number" id="my-total-spent">₱0</div>
                    <div class="stat-label">Total Spent</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-number" id="my-delivered">0</div>
                    <div class="stat-label">Delivered</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                    <div class="stat-number" id="my-cancelled">0</div>
                    <div class="stat-label">Cancelled</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="stat-number" id="available-products">0</div>
                    <div class="stat-label">Available Products</div>
                </div>
            </div>

            <!-- Recent Orders - Full Width -->
            <div class="recent-section">
                <h3><i class="bi bi-clock-history"></i> My Recent Orders</h3>
                <div class="table-responsive">
                    <div class="table-card">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="recent-orders">
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <div class="spinner-border spinner-border-sm text-success me-2" role="status"></div>
                                        Loading your orders...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #009563, #00bb64); color: white;">
                    <h5 class="modal-title" id="orderDetailsModalLabel">
                        <i class="bi bi-receipt"></i> Order Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="orderDetailsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-success" role="status"></div>
                        <p class="mt-2">Loading order details...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>