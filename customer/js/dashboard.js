$(document).ready(function() {
    loadDashboardData();
});

function loadDashboardData() {
    $.getJSON('./php/dashboard/stats.php', function(data) {
        console.log('Dashboard data:', data);

        if (data.error) {
            console.error('Dashboard error:', data.error);
        }

       
        animateValue('my-total-orders', 0, data.my_total_orders || 0, 800);
        animateValue('my-pending-orders', 0, data.my_pending_orders || 0, 800);
        $('#my-total-spent').text('₱' + parseFloat(data.my_total_spent || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        animateValue('my-delivered', 0, data.my_delivered_orders || 0, 800);
        animateValue('my-cancelled', 0, data.my_cancelled_orders || 0, 800);
        animateValue('available-products', 0, data.available_products || 0, 800);


        let ordersHtml = '';
        if (data.recent_orders && data.recent_orders.length > 0) {
            data.recent_orders.forEach(order => {
                let statusClass = 'status-pending';
                if (order.status === 'Paid') statusClass = 'status-paid';
                else if (order.status === 'Delivered') statusClass = 'status-delivered';
                else if (order.status === 'Cancelled') statusClass = 'status-cancelled';
                

                let orderDate = order.order_date ? new Date(order.order_date).toLocaleDateString() : 'N/A';
                
                ordersHtml += `
                    <tr class="order-main-row" data-order-id="${order.order_id}">
                        <td><strong>#${order.order_id || 'N/A'}</strong></td>
                        <td>${orderDate}</td>
                        <td>₱${parseFloat(order.total_amount || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                        <td><span class="status-badge ${getPaymentStatusClass(order.payment_status)}">${order.payment_status || 'N/A'}</span></td>
                        <td><span class="status-badge ${statusClass}">${order.status || 'N/A'}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-success view-order-btn" data-order-id="${order.order_id}">
                                <i class="bi bi-eye"></i> View Details
                            </button>
                         </td>
                     </tr>
                `;
            });
        } else {
            ordersHtml = `
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No orders yet.<br>
                        <a href="inventory.php" class="btn btn-sm btn-success mt-2"><i class="bi bi-shop"></i> Start Shopping</a>
                     </td>
                 </tr>`;
        }
        $('#recent-orders').html(ordersHtml);
        

        $('.view-order-btn').on('click', function(e) {
            e.preventDefault();
            const orderId = $(this).data('order-id');
            viewOrderDetails(orderId);
        });
        

        $('.recent-section:has(#recent-items)').hide();

    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Failed to load dashboard data:', textStatus, errorThrown);
        $('#my-total-orders, #my-pending-orders, #my-delivered, #my-cancelled, #available-products').text('0');
        $('#my-total-spent').text('₱0.00');
        $('#recent-orders').html(`
            <tr>
                <td colspan="6" class="text-danger text-center py-4">
                    <i class="bi bi-exclamation-triangle fs-2 d-block mb-2"></i>
                    Failed to load dashboard data.<br>
                    <small>${escapeHtml(textStatus)}</small>
                 <tr>
              </tr>`);
    });
}


function viewOrderDetails(orderId) {
    
    const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
    modal.show();
    

    $('#orderDetailsContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-success" role="status"></div>
            <p class="mt-2">Loading order #${orderId} details...</p>
        </div>
    `);
    
    
    $.getJSON(`./php/dashboard/get_order_details.php?order_id=${orderId}`, function(data) {
        if (data.error) {
            $('#orderDetailsContent').html(`
                <div class="alert alert-danger m-3">
                    <i class="bi bi-exclamation-triangle"></i> 
                    ${escapeHtml(data.error)}
                </div>
            `);
            return;
        }
        
       
        let orderDate = data.order.order_date ? new Date(data.order.order_date).toLocaleDateString() : 'N/A';
        
       
        let detailsHtml = `
            <div class="order-details">
                <!-- Order Summary -->
                <div class="order-summary mb-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong><i class="bi bi-receipt"></i> Order ID:</strong> #${data.order.order_id}</p>
                            <p class="mb-1"><strong><i class="bi bi-calendar"></i> Order Date:</strong> ${orderDate}</p>
                            <p class="mb-1"><strong><i class="bi bi-credit-card"></i> Payment Method:</strong> ${data.order.payment_method || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong><i class="bi bi-wallet2"></i> Payment Status:</strong> 
                                <span class="status-badge ${getPaymentStatusClass(data.order.payment_status)}">${data.order.payment_status || 'N/A'}</span>
                            </p>
                            <p class="mb-1"><strong><i class="bi bi-truck"></i> Order Status:</strong> 
                                <span class="status-badge status-${data.order.status.toLowerCase()}">${data.order.status || 'N/A'}</span>
                            </p>
                            <p class="mb-1"><strong><i class="bi bi-cash-stack"></i> Total Amount:</strong> 
                                <span class="fw-bold text-success">₱${parseFloat(data.order.total_amount || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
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
        
        if (data.items && data.items.length > 0) {
            data.items.forEach(item => {
                
                detailsHtml += `
                    <tr>
                        <td><strong>${escapeHtml(item.item_type || 'N/A')}</strong></td>
                        <td>${escapeHtml(item.size || '-')}</td>
                        <td>${item.quantity || 0} ${escapeHtml(item.unit || '')}</td>
                        <td>₱${parseFloat(item.unit_price || 0).toFixed(2)}</td>
                        <td class="fw-bold text-success">₱${parseFloat(item.subtotal || 0).toFixed(2)}</td>
                    </tr>
                `;
            });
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
                                <td class="fw-bold text-success">₱${parseFloat(data.order.total_amount || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Delivery Information if available -->
                ${data.order.delivery_address ? `
                <div class="delivery-info mt-3 p-3 bg-info bg-opacity-10 rounded">
                    <h6 class="fw-bold mb-2"><i class="bi bi-geo-alt"></i> Delivery Information</h6>
                    <p class="mb-0">${escapeHtml(data.order.delivery_address)}</p>
                </div>
                ` : ''}
            </div>
        `;
        
        $('#orderDetailsContent').html(detailsHtml);
        
    }).fail(function(jqXHR, textStatus, errorThrown) {
        $('#orderDetailsContent').html(`
            <div class="alert alert-danger m-3">
                <i class="bi bi-exclamation-triangle"></i> 
                Failed to load order details. Please try again.<br>
                <small>${escapeHtml(textStatus)}</small>
            </div>
        `);
    });
}

function getPaymentStatusClass(status) {
    if (!status) return 'status-pending';
    status = status.toString().toLowerCase();
    if (status === 'paid') return 'status-paid';
    if (status === 'pending') return 'status-pending';
    if (status === 'cancelled') return 'status-cancelled';
    return 'status-pending';
}

function escapeHtml(text) {
    if (!text) return '';
    return text.toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function animateValue(id, start, end, duration) {
    const obj = document.getElementById(id);
    if (!obj) return;
    if (start === end) {
        obj.textContent = end;
        return;
    }
    const range = end - start;
    const minTimer = 50;
    let stepTime = Math.abs(Math.floor(duration / range));
    stepTime = Math.max(stepTime, minTimer);
    let startTime = new Date().getTime();
    let endTime = startTime + duration;
    let timer;

    function run() {
        let now = new Date().getTime();
        let remaining = Math.max((endTime - now) / duration, 0);
        let value = Math.round(end - (remaining * range));
        obj.textContent = value;
        if (value === end) {
            clearInterval(timer);
        }
    }

    timer = setInterval(run, stepTime);
    run();
}

// Reload data every 5 min
setInterval(loadDashboardData, 300000);