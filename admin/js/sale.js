let saleItems = [];
let currentSaleId = null;

function showSaveModal(id) {
    if (id) {
       
        currentSaleId = id;
        $("#save_id").val(id);
        $("#sale_id").val(id);
        
        
        $.post("php/sale/save.php", {
            action: 'get_sale',
            sale_id: id
        }, function(data) {
            let sale = JSON.parse(data);
            $("#txtdate").val(sale.sale_date);
            $("#txtpayment").val(sale.payment_method);
            $("#savedataLabel").text("Edit Sale");
        });
        
       
        $.get("php/sale/get_sale_items.php", { sale_id: id }, function(itemData) {
            saleItems = JSON.parse(itemData);
            // Add temp_id to each item for tracking
            for(let i = 0; i < saleItems.length; i++) {
                saleItems[i].temp_id = Date.now() + i;
            }
            renderItemsTable();
            updateTotalDisplay();
            $("#savedata").modal('show');
        });
    } else {
      
        currentSaleId = null;
        saleItems = [];
        $("#save_id").val("");
        $("#sale_id").val("");
        $("#txtdate").val(new Date().toISOString().split('T')[0]);
        $("#txtpayment").val("");
        $("#savedataLabel").text("Add Sale");
        renderItemsTable();
        updateTotalDisplay();
        $("#savedata").modal('show');
    }
}

function closeSave() {
    document.activeElement.blur();
    saleItems = [];
    currentSaleId = null;
    $("#savedata").modal('hide');
}

function addItemToSale() {
    let inv = $("#txtinventory").val();
    let qty = $("#txtqty").val();
    
    if (!inv) {
        alert("Please select an inventory item");
        return;
    }
    if (!qty || qty <= 0) {
        alert("Please enter a valid quantity");
        return;
    }
    
   
    let selectedOption = $("#txtinventory option:selected");
    let availableStock = parseInt(selectedOption.data("available"));
    
    if (parseFloat(qty) > availableStock) {
        alert("Insufficient stock. Only " + availableStock + " left.");
        return;
    }
    
    let itemType = selectedOption.data("item-type");
    let size = selectedOption.data("size");
    let unit = selectedOption.data("unit");
    let unitPrice = parseFloat(selectedOption.data("price"));
    let subtotal = unitPrice * parseFloat(qty);
    
  
    let existingIndex = saleItems.findIndex(item => item.inventory_id == inv);
    if (existingIndex !== -1) {
        let newQty = parseFloat(qty);
        let newSubtotal = saleItems[existingIndex].unit_price * newQty;
        saleItems[existingIndex].quantity = newQty;
        saleItems[existingIndex].subtotal = newSubtotal;
    } else {
        saleItems.push({
            temp_id: Date.now(),
            inventory_id: parseInt(inv),
            item_type: itemType,
            size: size,
            quantity: parseFloat(qty),
            unit: unit,
            unit_price: unitPrice,
            subtotal: subtotal
        });
    }
    
    renderItemsTable();
    updateTotalDisplay();
    $("#txtinventory").val("");
    $("#txtqty").val("");
}

function removeSaleItem(tempId) {
    saleItems = saleItems.filter(item => item.temp_id !== tempId);
    renderItemsTable();
    updateTotalDisplay();
}

function renderItemsTable() {
    let tableData = "";
    for (let i = 0; i < saleItems.length; i++) {
        tableData += `<tr>
            <td>${saleItems[i].item_type}</td>
            <td>${saleItems[i].size || 'N/A'}</td>
            <td>${saleItems[i].quantity}</td>
            <td>${saleItems[i].unit}</td>
            <td>₱${parseFloat(saleItems[i].unit_price).toFixed(2)}</td>
            <td>₱${parseFloat(saleItems[i].subtotal).toFixed(2)}</td>
            <td>
                <button type="button" onclick="removeSaleItem(${saleItems[i].temp_id})" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
    }
    if (saleItems.length === 0) {
        tableData = `<tr><td colspan="7" class="text-center">No items added</td></tr>`;
    }
    $("#sale_items_tbody").html(tableData);
}

function updateTotalDisplay() {
    let total = 0;
    for (let i = 0; i < saleItems.length; i++) {
        total += saleItems[i].subtotal;
    }
    $("#display_total_amount").text("₱" + total.toFixed(2));
    return total;
}

function save() {
    let date = $("#txtdate").val();
    let payment = $("#txtpayment").val();
    let saleId = $("#sale_id").val();
    
    if (!date) {
        alert("Please select sale date");
        return;
    }
    if (!payment) {
        alert("Please select payment method");
        return;
    }
    if (saleItems.length === 0) {
        alert("Please add at least one item to the sale");
        return;
    }
    
    let totalAmountValue = updateTotalDisplay();
    
    $.post("php/sale/save.php", {
        sale_id: saleId,
        sale_date: date,
        payment_method: payment,
        total_amount: totalAmountValue,
        items: JSON.stringify(saleItems)
    }, function(data) {
        let res = JSON.parse(data);
        alert(res.msg);
        if(res.status === "success") {
            get_sale();
            $("#sale")[0].reset();
            $("#savedata").modal('hide');
            saleItems = [];
            currentSaleId = null;
        }
    });
}

function get_sale() {
    $.get("php/sale/display.php", function(data) {
        let sale = JSON.parse(data);
        let table = $("#tb_sale");
        let tableData = "";
        for (let i = 0; i < sale.length; i++) {
            tableData += `<tr>
                <td>${sale[i].sale_id}</td>
                <td>${sale[i].sale_date}</td>
                <td>₱${parseFloat(sale[i].total_amount).toFixed(2)}</td>
                <td>${sale[i].payment_method}</td>
                <td>
                    <button onclick="showDeleteModal(${sale[i].sale_id})" class="btn btn-danger btn-sm me-1"><i class="bi bi-trash"></i></button>
                    <button onclick="showSaveModal(${sale[i].sale_id})" class="btn btn-success btn-sm me-1"><i class="bi bi-pencil-square"></i></button>
                    <button onclick="showSaleDetailsModal(${sale[i].sale_id}, '${sale[i].sale_date}', '${sale[i].total_amount}', '${sale[i].payment_method}')" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></button>
                </td>            
            </tr>`;
        }
        table.html(tableData);
    });
}

function showDeleteModal(id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
}

function delete_sale() {
    let id = $("#delete_id").val();
    $.post("php/sale/delete.php", { sale_id: id }, function(data) {
        alert("Deleted Successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_sale();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
}

function showSaleDetailsModal(saleId, saleDate, totalAmount, paymentMethod) {
    $("#modal_sale_id").text(saleId);
    $("#modal_sale_date").text(saleDate);
    $("#modal_total_amount").text("₱" + parseFloat(totalAmount).toFixed(2));
    $("#modal_payment_method").text(paymentMethod);

    $.get("php/sale/get_sale_items.php", { sale_id: saleId }, function(data) {
        let res = JSON.parse(data);
        let table = $("#sale_details_modal_tbody");
        let tableData = "";
        let grandTotal = 0;

        if (res.length > 0) {
            for (let i = 0; i < res.length; i++) {
                let subtotal = parseFloat(res[i].subtotal);
                grandTotal += subtotal;
                tableData += `<tr>
                    <td>${res[i].item_type}</td>
                    <td>${res[i].size ? res[i].size : 'N/A'}</td>
                    <td>${res[i].quantity}</td>
                    <td>${res[i].unit}</td>
                    <td>₱${parseFloat(res[i].unit_price).toFixed(2)}</td>
                    <td>₱${subtotal.toFixed(2)}</td>
                </tr>`;
            }
            $("#sale_details_tfoot").show();
            $("#grand_total").text("₱" + grandTotal.toFixed(2));
        } else {
            tableData = `<tr><td colspan="6" class="text-center">No items found</td></tr>`;
            $("#sale_details_tfoot").hide();
        }
        table.html(tableData);
        $("#saleDetailsModal").modal("show");
    });
}


function loadInventory() {
    $.post("php/sale/save.php", { action: 'get_inventory' }, function(data) {
        let inventory = JSON.parse(data);
        let options = '<option value="">Select Inventory</option>';
        for(let i = 0; i < inventory.length; i++){
            options += `<option value="${inventory[i].inventory_id}"
                        data-price="${inventory[i].price}"
                        data-item-type="${inventory[i].item_type}"
                        data-size="${inventory[i].size}"
                        data-unit="${inventory[i].unit}"
                        data-available="${inventory[i].quantity_available}">
                        ${inventory[i].item_type} - ${inventory[i].size} - ${inventory[i].unit} - ₱${inventory[i].price} (Stock: ${inventory[i].quantity_available})
                        </option>`;
        }
        $("#txtinventory").html(options);
    });
}


$(document).ready(function() {
    loadInventory();
});