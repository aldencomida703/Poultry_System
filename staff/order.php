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
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/bootstrap-icons.min.css">
    <title>Order</title>
</head>

<body>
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
            <li><a href="order.php" class="active"><i class="bi bi-cart-check"></i>Order</a></li>
            <li><a href="chicken.php"><i class="bi bi-feather"></i>Chicken</a></li>
            <li><a href="production.php"><i class="bi bi-clipboard2-data"></i>Egg Production</a></li>
            <li><a href="size.php"><i class="bi bi-egg"></i>Egg Size</a></li>
            <li><a href="customer.php"><i class="bi bi-person"></i>Customer</a></li>
            <li><a href="staff.php" ><i class="bi bi-people"></i>Staff</a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i>Log-Out</a></li>
        </ul>
    </div>
    
    <!-- Delete Modal -->
    <div class="modal fade" id="deletedata" tabindex="-1" aria-labelledby="deletedataLabel">
        <form id="frm">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deletedataLabel">Confirm Delete</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this permanently?</p>
                        <input type="hidden" id="delete_id">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeDelete()">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="delete_order()">Confirm Delete</button>
                    </div>
                </div>
            </div>
        </form>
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
                                <strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> <span id="modal_total_amount"></span><br>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-6">
                                <strong><i class="bi bi-credit-card"></i> Payment Method:</strong> <span id="modal_payment_method"></span><br>
                                <strong><i class="bi bi-wallet2"></i> Payment Status:</strong> <span id="modal_payment_status"></span><br>
                                <strong><i class="bi bi-truck"></i> Order Status:</strong> <span id="modal_order_status"></span>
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

    <hr>
    <div class="name-header">
        <h1><i class="bi bi-cart-check me-3"></i>Order</h1>
        <!-- Add Order button removed -->
    </div>
    <hr>
    <div class="table-card">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>Order Date</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Payment Status</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tb_order"></tbody>
        </table>
    </div>
</body>

</html>
<script src="./js/jquery.js"></script>
<script src="./js/bootstrap.bundle.min.js"></script>
<script src="./js/order.js"></script>
<script>
    get_order();
</script>