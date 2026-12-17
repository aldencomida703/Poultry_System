<?php
include_once "../../../conn.php";

// Check what action to perform based on request
if(isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Action: Get inventory list
    if($action == 'get_inventory') {
        $stmt = $conn->prepare("SELECT 
            a.inventory_id,
            a.item_type,
            b.size,
            a.unit,
            a.price,
            a.quantity_available 
        FROM tb_inventory as a 
        LEFT JOIN tb_egg_size as b ON b.egg_size_id = a.egg_size_id 
        WHERE a.quantity_available > 0
        ORDER BY a.item_type");
        $stmt->execute();
        $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($inventory);
        exit();
    }
    
    // Action: Get sale by ID
    if($action == 'get_sale') {
        $sale_id = $_POST['sale_id'];
        $stmt = $conn->prepare("SELECT * FROM tb_sales WHERE sale_id = ?");
        $stmt->bindParam(1, $sale_id);
        $stmt->execute();
        $sale = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($sale);
        exit();
    }
}

// Original save functionality with combined sale and sale details
if(isset($_POST['sale_date']) && isset($_POST['payment_method'])) {
    $sale_id = isset($_POST['sale_id']) ? $_POST['sale_id'] : '';
    $sale_date = $_POST['sale_date'];
    $payment_method = $_POST['payment_method'];
    $total_amount = isset($_POST['total_amount']) ? $_POST['total_amount'] : 0;
    $items = isset($_POST['items']) ? json_decode($_POST['items'], true) : array();
    
    try {
        $conn->beginTransaction();
        
        if (empty($sale_id)) {
            // Insert new sale
            $stmt = $conn->prepare("INSERT INTO tb_sales(sale_date, total_amount, payment_method) VALUES(?, ?, ?)");
            $stmt->bindParam(1, $sale_date);
            $stmt->bindParam(2, $total_amount);
            $stmt->bindParam(3, $payment_method);
            $stmt->execute();
            
            $sale_id = $conn->lastInsertId();
            
            // Insert sale details and update inventory
            foreach ($items as $item) {
                // Check stock
                $check = $conn->prepare("SELECT quantity_available FROM tb_inventory WHERE inventory_id = ?");
                $check->bindParam(1, $item['inventory_id']);
                $check->execute();
                $available = $check->fetch(PDO::FETCH_ASSOC);
                
                if ($available['quantity_available'] < $item['quantity']) {
                    $conn->rollBack();
                    echo json_encode(["status" => "error", "msg" => "Insufficient stock for item ID: " . $item['inventory_id']]);
                    exit();
                }
                
                // Insert sale detail
                $stmt2 = $conn->prepare("INSERT INTO tb_sales_details (sale_id, inventory_id, quantity, unit_price, subtotal) 
                    SELECT ?, ?, ?, price, (price * ?) 
                    FROM tb_inventory 
                    WHERE inventory_id = ?");
                $stmt2->bindParam(1, $sale_id);
                $stmt2->bindParam(2, $item['inventory_id']);
                $stmt2->bindParam(3, $item['quantity']);
                $stmt2->bindParam(4, $item['quantity']);
                $stmt2->bindParam(5, $item['inventory_id']);
                $stmt2->execute();
                
                // Update inventory stock
                $updateInv = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available - ? WHERE inventory_id = ?");
                $updateInv->bindParam(1, $item['quantity']);
                $updateInv->bindParam(2, $item['inventory_id']);
                $updateInv->execute();
            }
            
            $conn->commit();
            echo json_encode(["status" => "success", "msg" => "Sale added successfully!"]);
            
        } else {
            // Update existing sale
            $stmt = $conn->prepare("UPDATE tb_sales SET sale_date = ?, total_amount = ?, payment_method = ? WHERE sale_id = ?");
            $stmt->bindParam(1, $sale_date);
            $stmt->bindParam(2, $total_amount);
            $stmt->bindParam(3, $payment_method);
            $stmt->bindParam(4, $sale_id);
            $stmt->execute();
            
            // Get old sale details to restore inventory
            $oldItems = $conn->prepare("SELECT inventory_id, quantity FROM tb_sales_details WHERE sale_id = ?");
            $oldItems->bindParam(1, $sale_id);
            $oldItems->execute();
            $oldItemsList = $oldItems->fetchAll(PDO::FETCH_ASSOC);
            
            // Restore inventory for old items
            foreach ($oldItemsList as $oldItem) {
                $restoreInv = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available + ? WHERE inventory_id = ?");
                $restoreInv->bindParam(1, $oldItem['quantity']);
                $restoreInv->bindParam(2, $oldItem['inventory_id']);
                $restoreInv->execute();
            }
            
            // Delete old sale details
            $deleteOld = $conn->prepare("DELETE FROM tb_sales_details WHERE sale_id = ?");
            $deleteOld->bindParam(1, $sale_id);
            $deleteOld->execute();
            
            // Insert new sale details and update inventory
            foreach ($items as $item) {
                // Check stock
                $check = $conn->prepare("SELECT quantity_available FROM tb_inventory WHERE inventory_id = ?");
                $check->bindParam(1, $item['inventory_id']);
                $check->execute();
                $available = $check->fetch(PDO::FETCH_ASSOC);
                
                if ($available['quantity_available'] < $item['quantity']) {
                    $conn->rollBack();
                    echo json_encode(["status" => "error", "msg" => "Insufficient stock for item ID: " . $item['inventory_id']]);
                    exit();
                }
                
                // Insert sale detail
                $stmt2 = $conn->prepare("INSERT INTO tb_sales_details (sale_id, inventory_id, quantity, unit_price, subtotal) 
                    SELECT ?, ?, ?, price, (price * ?) 
                    FROM tb_inventory 
                    WHERE inventory_id = ?");
                $stmt2->bindParam(1, $sale_id);
                $stmt2->bindParam(2, $item['inventory_id']);
                $stmt2->bindParam(3, $item['quantity']);
                $stmt2->bindParam(4, $item['quantity']);
                $stmt2->bindParam(5, $item['inventory_id']);
                $stmt2->execute();
                
                // Update inventory stock
                $updateInv = $conn->prepare("UPDATE tb_inventory SET quantity_available = quantity_available - ? WHERE inventory_id = ?");
                $updateInv->bindParam(1, $item['quantity']);
                $updateInv->bindParam(2, $item['inventory_id']);
                $updateInv->execute();
            }
            
            $conn->commit();
            echo json_encode(["status" => "success", "msg" => "Sale updated successfully!"]);
        }
        
    } catch(Exception $e) {
        $conn->rollBack();
        echo json_encode(["status" => "error", "msg" => "Error: " . $e->getMessage()]);
    }
    exit();
}

// If no parameters, return error
echo json_encode(["status" => "error", "msg" => "Invalid request"]);
?>