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
    <title>Egg Production</title>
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
            <li><a href="order.php"><i class="bi bi-cart-check"></i>Order</a></li>
            <li><a href="chicken.php"><i class="bi bi-feather"></i>Chicken</a></li>
            <li><a href="production.php" class="active"><i class="bi bi-clipboard2-data"></i>Egg Production</a></li>
            <li><a href="size.php"><i class="bi bi-egg"></i>Egg Size</a></li>
            <li><a href="customer.php"><i class="bi bi-person"></i>Customer</a></li>
            <li><a href="account.php" ><i class="bi bi-person-circle"></i><span>Account</span></a></li>
            <li><a href="../../system/index.php?active=login"><i class="bi bi-box-arrow-right"></i>Log-Out</a></li>

        </ul>
    </div>
    <div class="modal fade" id="deletedata" tabindex="-1" arial-labelledby="deletedataLabel">
        <form id="frm">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deletedataLabel">Confirm Delete</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" arial-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this permanently?</p>
                        <input type="hidden" id="delete_id">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeDelete()">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="delete_egg_production()">Confirm Delete</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="editdata" tabindex="-1" arial-labelledby="editdataLabel">
        <form id="frm">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editdataLabel">Edit Egg Production</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" arial-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id">
                        <label>Egg Size :</label>
                        <select id="edit_size" class="form-control mb-2" required>
                            <option value="">Select Egg Size</option>
                        </select>
                        <label>Quantity :</label>
                        <input type="text" id="edit_qty" placeholder="Quantity" class="form-control mb-2" required>
                        <label>Date Collected :</label>
                        <input type="date" id="edit_date" placeholder="Date_Collected" class="form-control mb-2" required>
                        <label>Note :</label>
                        <input type="text" id="edit_note" placeholder="Note" class="form-control mb-2" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeEdit()">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="updateEgg()">Update Egg Production</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- add data -->
    <div class="modal fade" id="savedata" tabindex="-1" aria-labelledby="savedataLabel">
        <form id="egg">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="savedataLabel">Add Egg Production</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label>Egg Size :</label>
                        <select id="egg_size_id" class="form-control mb-2" required>
                            <option value="">Select Egg Size</option>
                        </select>
                        <label>Quantity :</label>
                        <input class="form-control mb-2" type="number" id="number_quantity" placeholder="Quantity" required>
                        <label>Note :</label>
                        <input class="form-control mb-2" type="text" id="txt_notes" placeholder="Note" required>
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
        <h1><i class="bi bi-clipboard2-data me-3"></i>Egg Production</h1>
        <button onclick="showSaveModal()" class="btn btn-primary me-5">Add Egg Production</button>
    </div>
    <hr>
    <div class="table-card">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Egg Size Name</th>
                    <th>Quantity</th>
                    <th>Date Collected</th>
                    <th>Note</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="tb_egg"></tbody>
        </table>
    </div>

</body>

</html>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="./js/production.js"></script>
<script>
    get_egg();
    $("#egg").submit(function(e) {
        e.preventDefault();
        add_egg();
    })
</script>