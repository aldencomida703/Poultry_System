function get_order() {
    $.get("php/order/display.php", function (data) {
        let res = JSON.parse(data);
        let order = res.order;
        let table = $("#tb_order");
        let tableData = "";
        for (let i = 0; i < order.length; i++) {
            let customerName = order[i].last_name + ", " + order[i].first_name;
            tableData += `<tr>
                <td>${order[i].order_id}</td>
                <td>${order[i].last_name}</td>
                <td>${order[i].first_name}</td>
                <td>${order[i].order_date}</td>
                <td>₱${parseFloat(order[i].total_amount).toFixed(2)}</td>
                <td>${order[i].payment_method}</td>
                <td>${order[i].payment_status}</td>
                <td>${order[i].status}</td>
                <td>
                    <button onclick="updatePaymentStatus(${order[i].order_id}, 'Paid')" class="btn btn-success btn-sm me-1" title="Mark as Paid"><i class="bi bi-credit-card-2-front"></i></button>
                    <button onclick="updateOrderStatus(${order[i].order_id}, 'Delivered')" class="btn btn-primary btn-sm me-1" title="Mark as Delivered"><i class="bi bi-truck"></i></button>
                    <button onclick="showDeleteModal(${order[i].order_id})" class="btn btn-danger btn-sm me-1"><i class="bi bi-trash"></i></button>
                    <button onclick="showOrderDetailsModal(${order[i].order_id}, '${customerName.replace(/'/g, "\\'")}', '${order[i].order_date}', '${order[i].total_amount}', '${order[i].payment_method}', '${order[i].payment_status}', '${order[i].status}')" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></button>
                </td>
            </tr>`;
        }
        table.html(tableData);
    });
}

function updatePaymentStatus(orderId, newPaymentStatus) {
    if (confirm("Are you sure you want to mark payment as " + newPaymentStatus + "?")) {
        $.post("php/order/update_status.php", { 
            order_id: orderId, 
            payment_status: newPaymentStatus
        }, function (data) {
            alert("Payment status updated to " + newPaymentStatus + "!");
            get_order();
        });
    }
}

function updateOrderStatus(orderId, newOrderStatus) {
    if (confirm("Are you sure you want to mark order as " + newOrderStatus + "?")) {
        $.post("php/order/update_status.php", { 
            order_id: orderId, 
            order_status: newOrderStatus
        }, function (data) {
            alert("Order status updated to " + newOrderStatus + "!");
            get_order();
        });
    }
}

function showDeleteModal(id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
}

function delete_order() {
    let id = $("#delete_id").val();
    $.post("php/order/delete.php", { order_id: id }, function (data) {
        alert("Deleted Successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_order();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
}

// Order Details Modal Function
function showOrderDetailsModal(orderId, customerName, orderDate, totalAmount, paymentMethod, paymentStatus, orderStatus) {
    // Set order summary data
    $("#modal_order_id").text(orderId);
    $("#modal_customer_name").text(customerName);
    $("#modal_order_date").text(orderDate);
    $("#modal_total_amount").text("₱" + parseFloat(totalAmount).toFixed(2));
    $("#modal_payment_method").text(paymentMethod);
    $("#modal_payment_status").text(paymentStatus);
    $("#modal_order_status").text(orderStatus);
    
    // Fetch order items
    $.get("php/order/get_order_items.php", { order_id: orderId }, function(data) {
        let res = JSON.parse(data);
        let table = $("#order_details_modal_tbody");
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
            $("#order_details_tfoot").show();
            $("#grand_total").text("₱" + grandTotal.toFixed(2));
        } else {
            tableData = `<tr><td colspan="6" class="text-center">No items found</td></tr>`;
            $("#order_details_tfoot").hide();
        }
        table.html(tableData);
        $("#orderDetailsModal").modal("show");
    });
}