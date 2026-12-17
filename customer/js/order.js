function viewOrderDetails(orderId) {
  
    const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
    modal.show();
    
  
    $('#orderDetailsContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-success" role="status"></div>
            <p class="mt-2">Loading order #${orderId} details...</p>
        </div>
    `);
    
  
    $.getJSON("php/order/get_order_details.php", { order_id: orderId }, function(data) {
        if (data.success) {
            displayOrderDetails(data.order, data.items);
        } else {
            $('#orderDetailsContent').html(`
                <div class="alert alert-danger m-3">
                    <i class="bi bi-exclamation-triangle"></i> 
                    ${escapeHtml(data.message || "Failed to load order details.")}
                </div>
            `);
        }
    }).fail(function() {
        $('#orderDetailsContent').html(`
            <div class="alert alert-danger m-3">
                <i class="bi bi-exclamation-triangle"></i> 
                Unable to load order details. Please try again.
            </div>
        `);
    });
}

function displayOrderDetails(order, items) {

    let orderDate = order.order_date ? new Date(order.order_date).toLocaleDateString() : 'N/A';
    
  
    let detailsHtml = `
        <div class="order-details">
            <!-- Order Summary -->
            <div class="order-summary mb-4 p-3 bg-light rounded">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><strong><i class="bi bi-receipt"></i> Order ID:</strong> #${order.order_id}</p>
                        <p class="mb-1"><strong><i class="bi bi-calendar"></i> Order Date:</strong> ${orderDate}</p>
                        <p class="mb-1"><strong><i class="bi bi-credit-card"></i> Payment Method:</strong> ${escapeHtml(order.payment_method || 'N/A')}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong><i class="bi bi-wallet2"></i> Payment Status:</strong> 
                            <span class="status-badge ${getStatusClass(order.payment_status)}">${order.payment_status || 'N/A'}</span>
                        </p>
                        <p class="mb-1"><strong><i class="bi bi-truck"></i> Order Status:</strong> 
                            <span class="status-badge ${getStatusClass(order.status)}">${order.status || 'N/A'}</span>
                        </p>
                        <p class="mb-1"><strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> 
                            <span class="fw-bold text-success">₱${formatMoney(order.total_amount)}</span>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Order Items -->
            <h6 class="fw-bold mb-3"><i class="bi bi-box-seam"></i> Order Items</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
    `;
    
    if (items && items.length > 0) {
        for (let i = 0; i < items.length; i++) {
            const item = items[i];

            detailsHtml += `
                <tr>
                    <td><strong>${escapeHtml(item.item_type || 'N/A')}</strong></td>
                    <td>${escapeHtml(item.size || '-')}</td>
                    <td>${item.quantity || 0} ${escapeHtml(item.unit || '')}</td>
                    <td>₱${formatMoney(item.unit_price)}</td>
                    <td class="fw-bold text-success">₱${formatMoney(item.subtotal)}</td>
                </tr>
            `;
        }
    } else {
        detailsHtml += `
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="bi bi-inbox"></i> No items found for this order.
                  </td>
              </tr>
        `;
    }
    
    detailsHtml += `
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold text-success">₱${formatMoney(order.total_amount)}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    `;
    
    $('#orderDetailsContent').html(detailsHtml);
}

function get_order() {
    $.get("php/order/display.php", function (res) {
        const order = res.order || [];
        const grid = $("#orders_grid");

        grid.empty();

        if (order.length === 0) {
            grid.html(`
                <div class="empty-state-card">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-2">No orders found yet.</p>
                    <a href="inventory.php" class="btn btn-outline-success btn-sm mt-2">Start Shopping</a>
                </div>
            `);
            return;
        }

        let html = "";

        for (let i = 0; i < order.length; i++) {
            const pStatusClass = getStatusClass(order[i].payment_status);
            const oStatusClass = getStatusClass(order[i].status);
            const totalAmount = formatMoney(order[i].total_amount);

            const orderDate = order[i].order_date ?
                new Date(order[i].order_date).toLocaleDateString('en-PH', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                }) : '-';

            html += `
            <div class="record-card">
                <div class="record-card-header">
                    <div>
                        <div class="record-title">Order #${order[i].order_id}</div>
                        <div class="record-subtitle"><i class="bi bi-calendar3"></i> ${orderDate}</div>
                    </div>
                    <span class="record-pill">
                        <i class="bi bi-cash-stack"></i> ${escapeHtml(order[i].payment_method || 'Cash')}
                    </span>
                </div>
                
                <div class="record-meta">
                    <div class="record-line">
                        <span class="record-label">Total Amount</span>
                        <span class="record-amount">₱${totalAmount}</span>
                    </div>
                    <div class="record-line">
                        <span class="record-label">Payment Status</span>
                        <span class="status-badge ${pStatusClass}">${order[i].payment_status || 'Pending'}</span>
                    </div>
                    <div class="record-line">
                        <span class="record-label">Order Status</span>
                        <span class="status-badge ${oStatusClass}">${order[i].status || 'Pending'}</span>
                    </div>
                </div>
                
                <div class="record-actions mt-3">
                    <button onclick="viewOrderDetails(${order[i].order_id})" 
                            class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-eye"></i> View Order Details
                    </button>
                </div>`;

      
            if ((order[i].status || '').toLowerCase() === 'pending') {
                html += `
                <div class="record-actions mt-2">
                    <button onclick="cancelOrder(${order[i].order_id})" 
                            class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-x-circle"></i> Cancel Order
                    </button>
                </div>`;
            }

            html += `</div>`;
        }

        grid.html(html);

    }).fail(function() {
        $("#orders_grid").html(`
            <div class="empty-state-card">
                <i class="bi bi-exclamation-triangle fs-1"></i>
                <p class="mt-2">Unable to load orders. Please check your connection.</p>
            </div>
        `);
    });
}

function getStatusClass(status) {
    const value = (status || '').toLowerCase();
    if (value === 'pending') return 'status-pending';
    if (value === 'paid') return 'status-paid';
    if (value === 'delivered') return 'status-delivered';
    if (value === 'cancelled') return 'status-cancelled';
    return 'status-pending';
}

function formatMoney(amount) {
    const value = Number(amount || 0);
    return value.toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function cancelOrder(orderId) {
    if (!confirm("Are you sure you want to cancel this order? This action cannot be undone.")) {
        return;
    }


    const $cancelBtn = $(event.target).closest('button');
    const originalText = $cancelBtn.html();
    $cancelBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Cancelling...');

    $.post("php/order/cancel.php", { order_id: orderId }, function (res) {
        if (res.success) {
  
            showToast(res.message || "Order cancelled successfully.", "success");
            get_order();
        } else {
         
            let errorMsg = res.message || "Failed to cancel order.";
            if (res.debug) {
                console.error("Cancel Error:", res.debug);
                errorMsg += " Check console for details.";
            }
            showToast(errorMsg, "error");
            $cancelBtn.prop('disabled', false).html(originalText);
        }
    }).fail(function(xhr, status, error) {
        showToast("Connection error. Please try again.", "error");
        $cancelBtn.prop('disabled', false).html(originalText);
    });
}

function escapeHtml(text) {
    if (!text) return '';
    return text.toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}


function showToast(message, type = "success") {

    if (!$("#toast-container").length) {
        $("body").append('<div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
    }
    
    const bgClass = type === "success" ? "bg-success" : "bg-danger";
    const icon = type === "success" ? "bi-check-circle" : "bi-exclamation-triangle";
    
    const toastId = "toast-" + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast show" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
            <div class="toast-header ${bgClass} text-white">
                <i class="bi ${icon} me-2"></i>
                <strong class="me-auto">${type === "success" ? "Success" : "Error"}</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                ${escapeHtml(message)}
            </div>
        </div>
    `;
    
    $("#toast-container").append(toastHtml);
    

    setTimeout(function() {
        $(`#${toastId}`).remove();
    }, 3000);
}