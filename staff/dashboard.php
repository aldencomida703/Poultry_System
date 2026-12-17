<?php
include_once('../conn.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: ./index.php");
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
    <title>Poultry Dashboard - Staff</title>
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
                <span class="user-role">Staff</span>
            </div>
            <h3>Poultry System</h3>
            <ul>
                <li><a href="dashboard.php" class="active"><i class="bi bi-window-dock"></i><span>Dashboard</span></a></li>
                <li><a href="inventory.php"><i class="bi bi-box-seam"></i><span>Inventory</span></a></li>
                <li><a href="sale.php"><i class="bi bi-bag"></i><span>Sale</span></a></li>
                <li><a href="order.php"><i class="bi bi-cart-check"></i><span>Order</span></a></li>
                <li><a href="chicken.php"><i class="bi bi-feather"></i><span>Chicken</span></a></li>
                <li><a href="production.php"><i class="bi bi-clipboard2-data"></i><span>Egg Production</span></a></li>
                <li><a href="size.php"><i class="bi bi-egg"></i><span>Egg Size</span></a></li>
                <li><a href="customer.php"><i class="bi bi-person"></i><span>Customer</span></a></li>
                <li><a href="account.php"><i class="bi bi-person-circle"></i><span>Account</span></a></li>
                <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i><span>Log-Out</span></a></li>
            </ul>
        </div>
    </div>
    <main>
        <div class="container-fluid mt-4">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h2><i class="bi bi-shield-lock"></i> Welcome back, Staff!</h2>
                <p>Here's your poultry management overview for today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-egg-fried"></i></div>
                    <div class="stat-number" id="total-chickens">0</div>
                    <div class="stat-label">Total Chickens</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-heart-pulse"></i></div>
                    <div class="stat-number" id="active-chickens">0</div>
                    <div class="stat-label">Sale Chickens</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div class="stat-number" id="total-customers">0</div>
                    <div class="stat-label">Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-cart-check"></i></div>
                    <div class="stat-number" id="total-orders">₱0</div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="stat-number" id="total-sales">₱0</div>
                    <div class="stat-label">Total Sales</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                    <div class="stat-number" id="total-income">₱0</div>
                    <div class="stat-label">Total Income</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stat-number" id="pending-orders">0</div>
                    <div class="stat-label">Pending Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="stat-number" id="low-stock">0</div>
                    <div class="stat-label">Low Stock</div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-section">
                <h3><i class="bi bi-receipt"></i> Latest Sales</h3>
                <div class="table-card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="recent-sales">
                            <tr>
                                <td colspan="3" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="recent-section">
                <h3><i class="bi bi-cart-check"></i> Latest Orders</h3>
                <div class="table-card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="recent-orders">
                            <tr>
                                <td colspan="4" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>


    <!-- Sale Details Modal -->
    <div class="modal fade" id="saleDetailsModal" tabindex="-1" aria-labelledby="saleDetailsModalLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="saleDetailsModalLabel"><i class="bi bi-receipt-cutoff"></i> Sale Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-6">
                            <div class="mb-6">
                                <strong><i class="bi bi-bag"></i> Sale ID:</strong> <span id="modal_sale_id"></span><br>
                                <strong><i class="bi bi-calendar"></i> Sale Date:</strong> <span id="modal_sale_date"></span><br>
                                <strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> <span id="modal_total_amount"></span><br>

                            </div>
                        </div>
                        <div class="col md-6">
                            <div class="md-6"> <strong><i class="bi bi-credit-card"></i> Payment Method:</strong> <span id="modal_payment_method"></span></div>
                        </div>
                    </div>
                    <hr>
                    <h5>Sale Items</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Item Type</th>
                                    <th>Egg Size</th>
                                    <th>Quantity</th>
                                    <th>Unit</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="sale_details_modal_tbody">
                                <tr>
                                    <td colspan="6" class="text-center">No items found</td>
                                </tr>
                            </tbody>
                            <tfoot id="sale_details_tfoot" style="display: none;">
                                <tr>
                                    <td colspan="5" style="text-align: right;"><strong>Grand Total:</strong></td>
                                    <td><strong id="grand_total">₱0.00</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="orderDetailsModalLabel"><i class="bi bi-ui-checks"></i> Order Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-6">
                                <strong><i class="bi bi-cart-check"></i> Order ID:</strong> <span id="modal_order_id"></span><br>
                                <strong><i class="bi bi-person"></i> Customer:</strong> <span id="modal_customer_name"></span><br>
                                <strong><i class="bi bi-calendar"></i> Order Date:</strong> <span id="modal_order_date"></span><br>
                                <strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> <span id="modal_total_amount_order"></span><br>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-6">
                                <strong><i class="bi bi-credit-card"></i> Payment Method:</strong> <span id="modal_payment_method_order"></span><br>
                                <strong><i class="bi bi-wallet2"></i> Payment Status:</strong> <span id="modal_payment_status_order"></span><br>
                                <strong><i class="bi bi-truck"></i> Order Status:</strong> <span id="modal_order_status_order"></span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h5>Order Items</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Item Type</th>
                                    <th>Egg Size</th>
                                    <th>Quantity</th>
                                    <th>Unit</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="order_details_modal_tbody">
                                <tr>
                                    <td colspan="6" class="text-center">No items found</td>
                                <tr>
                            </tbody>
                            <tfoot id="order_details_tfoot" style="display: none;">
                                <tr class="total-row">
                                    <td colspan="5" style="text-align: right;"><strong>Grand Total:</strong></td>
                                    <td><strong id="grand_total_order">₱0.00</strong></td>
                                </tr>
                            </tfoot>
                        </table>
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