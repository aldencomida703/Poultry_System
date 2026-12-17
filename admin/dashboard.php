<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ./index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poultry Dashboard - Admin</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/bootstrap-icons.min.css">
    <?php if (isset($_SESSION['login_success'])): ?>
        <script>
            alert("<?php echo addslashes($_SESSION['login_success']); ?>");
            <?php unset($_SESSION['login_success']); ?>
        </script>
    <?php endif; ?>
    <style>
        .low-stock-warning {
            background-color: #fff3cd !important;
        }
        .very-low-stock-warning {
            background-color: #f8d7da !important;
        }
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        .status-delivered {
            background: #cce5ff;
            color: #004085;
        }
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .status-processing {
            background: #d6d8db;
            color: #383d41;
        }
        .stat-card {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .badge-low {
            background: #ffc107;
            color: #000;
        }
        .badge-very-low {
            background: #dc3545;
            color: #fff;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><img src="../images/logo.png" alt="PoultryPro"></div>
            <div class="user-info">
                <span class="user-name">PoultryPro</span>
                <span class="user-role">Admin</span>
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
                <li><a href="staff.php"><i class="bi bi-people"></i><span>Staff</span></a></li>
                <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i><span>Log-Out</span></a></li>
            </ul>
        </div>
    </div>
    <main>
        <div class="container-fluid mt-4">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h2><i class="bi bi-shield-lock"></i> Welcome back, Admin!</h2>
                <p>Here's your poultry management overview for today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="dashboard-stats">
                <div class="stat-card" onclick="window.location.href='chicken.php'">
                    <div class="stat-icon"><i class="bi bi-feather"></i></div>
                    <div class="stat-number" id="total-chickens">0</div>
                    <div class="stat-label">Total Chickens</div>
                </div>
                <div class="stat-card" onclick="window.location.href='chicken.php?status=Sale'">
                    <div class="stat-icon"><i class="bi bi-heart-pulse"></i></div>
                    <div class="stat-number" id="active-chickens">0</div>
                    <div class="stat-label">Sale Chickens</div>
                </div>
                <div class="stat-card" onclick="window.location.href='customer.php'">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div class="stat-number" id="total-customers">0</div>
                    <div class="stat-label">Customers</div>
                </div>
                <div class="stat-card" onclick="window.location.href='order.php'">
                    <div class="stat-icon"><i class="bi bi-cart-check"></i></div>
                    <div class="stat-number" id="total-orders">₱0</div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card" onclick="window.location.href='sale.php'">
                    <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="stat-number" id="total-sales">₱0</div>
                    <div class="stat-label">Total Sales</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                    <div class="stat-number" id="total-income">₱0</div>
                    <div class="stat-label">Total Income</div>
                </div>
                <div class="stat-card" onclick="window.location.href='order.php?status=Pending'">
                    <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stat-number" id="pending-orders">0</div>
                    <div class="stat-label">Pending Orders</div>
                </div>
                <div class="stat-card" onclick="window.location.href='inventory.php'">
                    <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="stat-number" id="low-stock">0</div>
                    <div class="stat-label">Low Stock Items</div>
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
                                <td colspan="4" class="text-center text-muted">Loading...</td>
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
                                <td colspan="5" class="text-center text-muted">Loading...</td>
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
                        <div class="col-md-6">
                            <strong><i class="bi bi-bag"></i> Sale ID:</strong> <span id="modal_sale_id"></span><br>
                            <strong><i class="bi bi-calendar"></i> Sale Date:</strong> <span id="modal_sale_date"></span><br>
                            <strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> <span id="modal_total_amount"></span><br>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="bi bi-credit-card"></i> Payment Method:</strong> <span id="modal_payment_method"></span>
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
                            <strong><i class="bi bi-cart-check"></i> Order ID:</strong> <span id="modal_order_id"></span><br>
                            <strong><i class="bi bi-person"></i> Customer:</strong> <span id="modal_customer_name"></span><br>
                            <strong><i class="bi bi-calendar"></i> Order Date:</strong> <span id="modal_order_date"></span><br>
                            <strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> <span id="modal_total_amount_order"></span><br>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="bi bi-credit-card"></i> Payment Method:</strong> <span id="modal_payment_method_order"></span><br>
                            <strong><i class="bi bi-wallet2"></i> Payment Status:</strong> <span id="modal_payment_status_order" class="badge"></span><br>
                            <strong><i class="bi bi-truck"></i> Order Status:</strong> <span id="modal_order_status_order" class="badge"></span>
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
                                </tr>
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
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/dashboard.js"></script>
</body>

</html>