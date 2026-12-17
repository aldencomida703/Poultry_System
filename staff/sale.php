<?php
include_once('../conn.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: ./index.php");
    exit();
}$stmt = $conn->prepare('SELECT a.last_name, a.first_name From tb_staff as a left join tb_users as b on a.user_id=b.user_id where b.user_id=? ');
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
    <title>Sale</title>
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
            <li><a href="sale.php" class="active"><i class="bi bi-bag"></i>Sale</a></li>
            <li><a href="order.php"><i class="bi bi-cart-check"></i>Order</a></li>
            <li><a href="chicken.php"><i class="bi bi-feather"></i>Chicken</a></li>
            <li><a href="production.php"><i class="bi bi-clipboard2-data"></i>Egg Production</a></li>
            <li><a href="size.php"><i class="bi bi-egg"></i>Egg Size</a></li>
            <li><a href="customer.php"><i class="bi bi-person"></i>Customer</a></li>
            <li><a href="staff.php"><i class="bi bi-people"></i>Staff</a></li>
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
                        <button type="button" class="btn btn-danger" onclick="delete_sale()">Confirm Delete</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Add/Edit Sale Modal -->
    <div class="modal fade" id="savedata" tabindex="-1" aria-labelledby="savedataLabel">
        <form id="sale">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="savedataLabel">Add Sale</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="save_id">
                        <input type="hidden" id="sale_id">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Sale Date :</label>
                                <input type="date" id="txtdate" class="form-control mb-2">
                            </div>
                            <div class="col-md-6">
                                <label>Payment Method :</label>
                                <select id="txtpayment" class="form-control mb-2" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="GCash">GCash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>
                        </div>
                        
                        <hr>
                        <h5><i class="bi bi-cart-plus"></i> Sale Items</h5>
                        
                        <!-- Add Item Form -->
                        <div class="row mb-3">
                            <div class="col-md-5">
                                <label>Inventory Item :</label>
                                <select id="txtinventory" class="form-control mb-2">
                                    <option value="">Select Inventory</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Quantity :</label>
                                <input type="number" id="txtqty" class="form-control mb-2" placeholder="Quantity">
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-primary form-control" onclick="addItemToSale()">Add Item</button>
                            </div>
                        </div>
                        
                        <!-- Items Table -->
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
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="sale_items_tbody">
                                    <tr><td colspan="7" class="text-center">No items added</td></tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" style="text-align: right;"><strong>Total Amount:</strong></td>
                                        <td colspan="2"><strong id="display_total_amount">₱0.00</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeSave()">Cancel</button>
                        <button type="submit" class="btn btn-success">Save Sale</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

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

    <hr>
    <div class="name-header">
        <h1><i class="bi bi-bag me-3"></i>Sale</h1>
        <button onclick="showSaveModal()" class="btn btn-primary me-5">Add Sale</button>
    </div>
    <hr>
    <div class="table-card">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sale Date</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tb_sale"></tbody>
        </table>
    </div>
</body>
</html>
<script src="./js/jquery.js"></script>
<script src="./js/bootstrap.bundle.min.js"></script>
<script src="./js/sale.js"></script>
<script>
    get_sale();
    $("#sale").submit(function(e) {
        e.preventDefault();
        save();
    });
</script>