<?php
include_once('../conn.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../../index.php");
    exit();
}

$stmt = $conn->prepare('SELECT a.last_name, a.first_name FROM tb_customers AS a LEFT JOIN tb_users AS b ON a.user_id = b.user_id WHERE b.user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/bootstrap-icons.min.css">
    <title>My Orders</title>
    <style>
        .order-summary {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }
        
        .order-summary h6 {
            color: #009563;
            margin-bottom: 15px;
        }
        
        .modal-details {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .detail-item:hover {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-paid {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #009563, #00bb64);
            color: white;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
    </style>
</head>

<body>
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
            <li><a href="inventory.php"><i class="bi bi-box-seam"></i><span>Products</span></a></li>
            <li><a href="order.php" class="active"><i class="bi bi-ui-checks"></i><span>Orders</span></a></li>
            <li><a href="account.php"><i class="bi bi-person-circle"></i><span>Account</span></a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i><span>Log-Out</span></a></li>
        </ul>
    </div>

    <main>
        <div class="section-shell mt-4">
            <div class="page-toolbar">
                <div>
                    <h1><i class="bi bi-cart-check me-3"></i> My Orders</h1>
                    <p class="text-muted mb-0">Track your poultry orders and their status.</p>
                </div>
                <a href="inventory.php" class="btn btn-success">
                    <i class="bi bi-shop-window"></i> Shop Now
                </a>
            </div>

            <div class="record-grid" id="orders_grid">
                <div class="empty-state-card">
                    <i class="bi bi-arrow-repeat fs-1 spin"></i>
                    <p class="mt-2">Loading orders...</p>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Order Details Modal (styled to match dashboard) -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel">
                        <i class="bi bi-receipt"></i> Order Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="orderDetailsContent">
                        <div class="text-center py-4">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading order details...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="./js/jquery.js"></script>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="./js/order.js"></script>
    <script>
        $(document).ready(function() {
            get_order();
        });
    </script>
</body>

</html>