<?php
include_once('../conn.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../../index.php");
    exit();
}
$stmt = $conn->prepare('SELECT a.last_name, a.first_name From tb_customers as a left join tb_users as b on a.user_id=b.user_id where b.user_id=? ');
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
    <title>Products - PoultryPro</title>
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
            <li><a href="dashboard.php"><i class="bi bi-window-dock"></i><span>Dashboard</span></a></li>
            <li><a href="inventory.php" class="active"><i class="bi bi-box-seam"></i><span>Products</span></a></li>
            <li><a href="order.php"><i class="bi bi-ui-checks"></i><span>Orders</span></a></li>
            <li><a href="account.php"><i class="bi bi-person-circle"></i><span>Account</span></a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i><span>Log-Out</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <main>
        <div class="container mt-4 pb-5">
            <div class="row align-items-center mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h1><i class="bi bi-shop-window me-3"></i> Fresh Poultry Products</h1>
                    <p class="text-muted mb-0">Browse our freshest poultry & eggs. Add to cart and order now!</p>
                </div>
                <div class="col-md-6">
                    <div class="search-bar mx-md-0 mx-auto">
                        <i class="bi bi-search"></i>
                        <input type="text" id="product_search" placeholder="Search products..." onkeyup="filterProducts()">
                    </div>
                </div>
            </div>

            <!-- Category Pills -->
            <div class="category-pills">
                <button class="category-pill active" data-cat="all" onclick="filterByCategory('all')">All</button>
                <button class="category-pill" data-cat="egg" onclick="filterByCategory('egg')">🥚 Eggs</button>
                <button class="category-pill" data-cat="chicken" onclick="filterByCategory('chicken')">🐔 Chicken</button>
            </div>

            <!-- Product Grid -->
            <div class="row g-4" id="products_grid">
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-arrow-repeat fs-1 spin"></i>
                    <p>Loading products...</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Cart Button -->
    <button class="fab-cart" data-bs-toggle="modal" data-bs-target="#cartModal">
        <i class="bi bi-cart3"></i>
        <span class="fab-count" id="cart_count">0</span>
    </button>

    <!-- Cart Modal with Payment Method Selection -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #009563, #00bb64); color: white;">
                    <h5 class="modal-title"><i class="bi bi-cart3"></i> Your Shopping Cart</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="cart_items"></div>
                    <hr>
                    
                    <!-- Payment Method Selection -->
                    <div class="payment-method-section mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-credit-card"></i> Payment Method</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="payment-option" onclick="selectPaymentMethod('cash')">
                                    <div class="d-flex align-items-center p-3 border rounded cursor-pointer" id="payment-cash" style="cursor: pointer;">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_cash" value="Cash" checked>
                                        </div>
                                        <div>
                                            <i class="bi bi-cash-stack fs-3 me-3" style="color: #009563;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Cash on Delivery</div>
                                            <small class="text-muted">Pay when you receive your order</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="payment-option" onclick="selectPaymentMethod('gcash')">
                                    <div class="d-flex align-items-center p-3 border rounded cursor-pointer" id="payment-gcash" style="cursor: pointer;">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_gcash" value="GCash">
                                        </div>
                                        <div>
                                            <i class="bi bi-phone fs-3 me-3" style="color: #009563;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">GCash</div>
                                            <small class="text-muted">Pay via GCash mobile payment</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="payment-option" onclick="selectPaymentMethod('bank')">
                                    <div class="d-flex align-items-center p-3 border rounded cursor-pointer" id="payment-bank" style="cursor: pointer;">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_bank" value="Bank Transfer">
                                        </div>
                                        <div>
                                            <i class="bi bi-bank fs-3 me-3" style="color: #009563;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Bank Transfer</div>
                                            <small class="text-muted">Pay via online banking</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="payment-option" onclick="selectPaymentMethod('card')">
                                    <div class="d-flex align-items-center p-3 border rounded cursor-pointer" id="payment-card" style="cursor: pointer;">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_card" value="Credit/Debit Card">
                                        </div>
                                        <div>
                                            <i class="bi bi-credit-card-2-front fs-3 me-3" style="color: #009563;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Credit/Debit Card</div>
                                            <small class="text-muted">Pay with card online</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    <div class="d-flex justify-content-between fw-bold h5">
                        <span>Total Amount:</span>
                        <span style="color: #009563;" id="cart_total">₱0.00</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Continue Shopping</button>
                    <button type="button" class="btn btn-success" onclick="checkout()">Place Order</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="./js/inventory.js"></script>
    
    <style>
        .payment-option:hover .border {
            border-color: #009563 !important;
            background-color: #f8f9fa;
        }
        .payment-option.selected .border {
            border-color: #009563 !important;
            background-color: #e8f5e9;
            border-width: 2px !important;
        }
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    
    <script>
        // Wait until everything is fully loaded
        $(document).ready(function() {
            getInventory();
            updateCartUI();
        });
    </script>
</body>
</html>