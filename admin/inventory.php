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
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/bootstrap-icons.min.css">

    <title>Inventory</title>
    <style>
        .low-stock {
            background-color: #fff3cd !important;
        }
        .low-stock td {
            background-color: #fff3cd !important;
        }
        .very-low-stock {
            background-color: #f8d7da !important;
        }
        .very-low-stock td {
            background-color: #f8d7da !important;
        }
        .filter-section {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            margin: 15px 0;
        }
        .filter-btn {
            padding: 8px 15px;
            border-radius: 20px;
            border: 2px solid #dee2e6;
            background: #fff;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            margin-right: 10px;
        }
        .filter-btn:hover {
            background: #e9ecef;
        }
        .filter-btn.active {
            border-color: #0d6efd;
            background: #0d6efd;
            color: #fff;
        }
        .filter-btn.active-low {
            border-color: #ffc107;
            background: #ffc107;
            color: #000;
        }
        .filter-btn.active-very-low {
            border-color: #dc3545;
            background: #dc3545;
            color: #fff;
        }
        .search-box {
            position: relative;
        }
        .search-box input {
            padding-left: 35px;
            border-radius: 20px;
        }
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .stock-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            margin-left: 5px;
        }
        .badge-low {
            background: #ffc107;
            color: #000;
        }
        .badge-very-low {
            background: #dc3545;
            color: #fff;
        }
        .filter-label {
            font-weight: 600;
            margin-right: 10px;
            color: #495057;
        }
        .filter-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><img src="../images/logo.png" alt="PoultryPro"></div>
            <div class="user-info">
                <span class="user-name">PoultryPro</span>
                <span class="user-role">Admin</span>
            </div>
        </div>
        <h3>Poultry System</h3>
        <ul>
            <li><a href="dashboard.php"><i class="bi bi-window-dock"></i>Dashboard</a></li>
            <li><a href="inventory.php" class="active"><i class="bi bi-box-seam"></i>Inventory</a></li>
            <li><a href="sale.php"><i class="bi bi-bag"></i>Sale</a></li>
            <li><a href="order.php"><i class="bi bi-cart-check"></i>Order</a></li>
            <li><a href="chicken.php"><i class="bi bi-feather"></i>Chicken</a></li>
            <li><a href="production.php"><i class="bi bi-clipboard2-data"></i>Egg Production</a></li>
            <li><a href="size.php"><i class="bi bi-egg"></i>Egg Size</a></li>
            <li><a href="customer.php"><i class="bi bi-person"></i>Customer</a></li>
            <li><a href="staff.php"><i class="bi bi-people"></i>Staff</a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i>Log-Out</a></li>
        </ul>
    </div>
    <!-- Delete -->
    <div class="modal fade" id="deletedata" tabindex="-1" aria-labelledby="deletedataLabel">
        <form id="frm">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deletedataLabel">Confirm Delete</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this item permanently?</p>
                        <input type="hidden" id="delete_id">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeDelete()">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="delete_inventory()">Confirm Delete</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- Edit -->
    <div class="modal fade" id="editdata" tabindex="-1" aria-labelledby="editdataLabel">
        <form id="frm">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editdataLabel">Edit Item</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id">
                        <label>Item Type :</label>
                        <input type="text" id="edit_item" placeholder="Item Type" class="form-control mb-2">
                        <div id="edit_chicken_fields" style="display:none;">
                            <label>Chicken Breed :</label>
                            <input type="text" id="edit_breed" placeholder="Chicken Breed" class="form-control mb-2">
                            <label>Weight per Chicken (kg) :</label>
                            <input type="number" step="0.01" id="edit_weight" placeholder="Weight per chicken" class="form-control mb-2">
                        </div>
                        <label>Egg Size :</label>
                        <select id="edit_size" class="form-control mb-2">
                            <option value="">Select Egg Size</option>
                        </select>
                        <label>Quantity :</label>
                        <input type="number" class="form-control mb-2" id="edit_quantity" placeholder="Quantity" step="0.01">
                        <label>Unit :</label>
                        <input type="text" class="form-control mb-2" id="edit_unit" placeholder="Unit" required>
                        <label>Price :</label>
                        <input type="number" step="0.01" id="edit_price" placeholder="Price" class="form-control mb-2" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeEdit()">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="updateItem()">Update Item</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- add data -->
    <div class="modal fade" id="savedata" tabindex="-1" aria-labelledby="savedataLabel">
        <form id="inventory">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="savedataLabel">Add Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label>Item Type :</label>
                        <select id="item" class="form-control mb-2">
                            <option value="">Select Item Type</option>
                            <option value="Egg">Egg</option>
                            <option value="Chicken">Chicken</option>
                        </select>
                        <div id="chicken_fields" style="display:none;">
                            <label>Chicken Breed :</label>
                            <input type="text" id="chicken_breed" placeholder="Chicken Breed" class="form-control mb-2">
                            <label>Weight per Chicken (kg) :</label>
                            <input type="number" step="0.01" id="chicken_weight" placeholder="Weight per chicken in kg" class="form-control mb-2">
                        </div>
                        <div id="egg_fields">
                            <label>Egg Size :</label>
                            <select id="egg_size_id" class="form-control mb-2">
                                <option value="">Select Egg Size</option>
                            </select>
                        </div>
                        <label>Quantity :</label>
                        <input class="form-control mb-2" type="number" id="quantity" placeholder="Quantity" step="0.01">
                        <label>Price :</label>
                        <input class="form-control mb-2" type="number" step="0.01" id="price" placeholder="Price">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeSave()">Cancel</button>
                        <button type="submit" class="btn btn-success">Add</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <hr>
    <div class="name-header">
        <h1><i class="bi bi-box-seam me-3"></i>Production Inventory</h1>
        <button onclick="showSaveModal()" class="btn btn-primary me-5">Add Product</button>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="row">
            <div class="col-md-4">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="search_input" class="form-control" placeholder="Search by Breed, Type, or Size..." onkeyup="getInventory()">
                </div>
            </div>
            <div class="col-md-4">
                <select id="filter_type" class="form-control" onchange="getInventory()">
                    <option value="all">All Types</option>
                    <option value="Egg">Egg</option>
                    <option value="Chicken">Chicken</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="filter-group">
                    <span class="filter-label">Stock:</span>
                    <button class="filter-btn active" id="filter_all" onclick="setStockFilter('all')">
                        <i class="bi bi-list-ul"></i> All
                    </button>
                    <button class="filter-btn" id="filter_low" onclick="setStockFilter('low')">
                        <i class="bi bi-exclamation-triangle"></i> Low
                    </button>
                    <button class="filter-btn" id="filter_very_low" onclick="setStockFilter('very_low')">
                        <i class="bi bi-exclamation-circle"></i> Very Low
                    </button>
                </div>
            </div>
        </div>
    </div>
    <hr>
   
    <div class="table-card">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item Type</th>
                    <th>Breed</th>
                    <th>Weight (kg)</th>
                    <th>Egg Size</th>
                    <th>Quantity Available</th>
                    <th>Unit</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tb_inventory"></tbody>
        </table>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="./js/inventory.js"></script>
    <script>
        getInventory();
        $("#inventory").submit(function(e) {
            e.preventDefault();
            add_inventory();
        });
        
        // Load filter options
        function loadFilterOptions() {
            $.get("php/inventory/get_filter_options.php", function(data) {
                let res = JSON.parse(data);
            });
        }
        
        loadFilterOptions();
    </script>
</body>

</html>