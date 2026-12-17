$(document).ready(function() {
    loadDashboardData();
    // Auto-refresh every 60 seconds
    setInterval(loadDashboardData, 60000);
});

function loadDashboardData() {
    $.getJSON('./php/dashboard/stats.php', function(data) {
        console.log('Dashboard data:', data);
        if (data.error) {
            console.error('Dashboard error:', data.error);
            return;
        }

        $('#total-chickens').text(data.total_chickens || 0);
        $('#active-chickens').text(data.active_chickens || 0);
        $('#total-customers').text(data.total_customers || 0);
        $('#total-orders').text('₱' + parseFloat(data.total_orders || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#total-sales').text('₱' + parseFloat(data.total_sales || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#total-income').text('₱' + parseFloat(data.total_income || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#pending-orders').text(data.pending_orders || 0);
        $('#low-stock').text(data.low_stock || 0);

        // Render recent sales
        let salesHtml = '';
        if (data.recent_sales && data.recent_sales.length > 0) {
            data.recent_sales.forEach(function(sale) {
                salesHtml += `
                    <tr>
                        <td>#${sale.sale_id || 'N/A'}</td>
                        <td>${sale.sale_date ? new Date(sale.sale_date).toLocaleDateString() : 'N/A'}</td>
                        <td>₱${parseFloat(sale.total_amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                        <td>
                            <button onclick="showSaleDetailsModal(${sale.sale_id})" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i> View Details
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            salesHtml = '<tr><td colspan="4" class="text-center text-muted">No recent sales</td></tr>';
        }
        $('#recent-sales').html(salesHtml);

        // Render recent orders
        let ordersHtml = '';
        if (data.recent_orders && data.recent_orders.length > 0) {
            data.recent_orders.forEach(function(order) {
                let statusClass = 'status-pending';
                if (order.status === 'Paid' || order.payment_status === 'Paid') statusClass = 'status-paid';
                else if (order.status === 'Delivered') statusClass = 'status-delivered';
                else if (order.status === 'Cancelled') statusClass = 'status-cancelled';
                else if (order.status === 'Processing') statusClass = 'status-processing';

                ordersHtml += `
                    <tr>
                        <td>#${order.order_id || 'N/A'}</td>
                        <td>${order.order_date ? new Date(order.order_date).toLocaleDateString() : 'N/A'}</td>
                        <td>₱${parseFloat(order.total_amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                        <td><span class="status-badge ${statusClass}">${order.status || order.payment_status || 'N/A'}</span></td>
                        <td>
                            <button onclick="showOrderDetailsModal(${order.order_id})" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i> View Details
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            ordersHtml = '<tr><td colspan="5" class="text-center text-muted">No recent orders</td></tr>';
        }
        $('#recent-orders').html(ordersHtml);
        
    }).fail(function(jqXHR, textStatus) {
        console.error('Failed to load dashboard data:', textStatus);
        $('#total-chickens, #active-chickens, #total-customers, #total-sales, #pending-orders, #low-stock').text('Error');
        $('#recent-sales, #recent-orders').html('<tr><td colspan="4" class="text-danger text-center">Load failed</td></tr>');
    });
}

// Sale Details Modal Function
function showSaleDetailsModal(saleId) {
    console.log('Loading sale details for ID:', saleId);
    
    // Show loading state
    $("#sale_details_modal_tbody").html('<tr><td colspan="6" class="text-center"><div class="spinner-border spinner-border-sm" role="status"></div> Loading...</td></tr>');
    $("#sale_details_tfoot").hide();
    
    $.getJSON("./php/dashboard/get_details.php", { sale_id: saleId }, function(data) {
        console.log('Sale details response:', data);
        
        if (data.success && data.sale) {
            // Set sale summary data
            $("#modal_sale_id").text('#' + data.sale.sale_id);
            $("#modal_sale_date").text(data.sale.sale_date);
            $("#modal_total_amount").text("₱" + parseFloat(data.sale.total_amount).toFixed(2));
            $("#modal_payment_method").text(data.sale.payment_method || 'N/A');
            
            // Build items table
            let tableData = "";
            let grandTotal = 0;
            
            if (data.items && data.items.length > 0) {
                for (let i = 0; i < data.items.length; i++) {
                    let subtotal = parseFloat(data.items[i].subtotal);
                    grandTotal += subtotal;
                    tableData += `
                        <tr>
                            <td>${data.items[i].item_type || 'N/A'}</td>
                            <td>${data.items[i].size ? data.items[i].size : 'N/A'}</td>
                            <td>${data.items[i].quantity}</td>
                            <td>${data.items[i].unit || 'pc'}</td>
                            <td>₱${parseFloat(data.items[i].unit_price || 0).toFixed(2)}</td>
                            <td>₱${subtotal.toFixed(2)}</td>
                        </tr>
                    `;
                }
                $("#sale_details_tfoot").show();
                $("#grand_total").text("₱" + grandTotal.toFixed(2));
            } else {
                tableData = '<tr><td colspan="6" class="text-center">No items found</td></tr>';
                $("#sale_details_tfoot").hide();
            }
            $("#sale_details_modal_tbody").html(tableData);
            $("#saleDetailsModal").modal("show");
        } else {
            $("#sale_details_modal_tbody").html('<tr><td colspan="6" class="text-center text-danger">Failed to load sale details: ' + (data.error || 'Unknown error') + '</td></tr>');
            $("#saleDetailsModal").modal("show");
        }
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX Error:', textStatus, errorThrown);
        $("#sale_details_modal_tbody").html('<tr><td colspan="6" class="text-center text-danger">Error loading data: ' + textStatus + '</td></tr>');
        $("#saleDetailsModal").modal("show");
    });
}

// Order Details Modal Function
function showOrderDetailsModal(orderId) {
    console.log('Loading order details for ID:', orderId);
    
    // Show loading state
    $("#order_details_modal_tbody").html('<tr><td colspan="6" class="text-center"><div class="spinner-border spinner-border-sm" role="status"></div> Loading...</td></tr>');
    $("#order_details_tfoot").hide();
    
    $.getJSON("./php/dashboard/get_details.php", { order_id: orderId }, function(data) {
        console.log('Order details response:', data);
        
        if (data.success && data.order) {
            // Set order summary data
            $("#modal_order_id").text('#' + data.order.order_id);
            $("#modal_customer_name").text(data.order.customer_name || 'Guest Customer');
            $("#modal_order_date").text(data.order.order_date);
            $("#modal_total_amount_order").text("₱" + parseFloat(data.order.total_amount).toFixed(2));
            $("#modal_payment_method_order").text(data.order.payment_method || 'N/A');
            
            // Set payment status badge
            let paymentStatus = data.order.payment_status || 'N/A';
            let paymentClass = 'bg-warning';
            if (paymentStatus === 'Paid') paymentClass = 'bg-success';
            else if (paymentStatus === 'Pending') paymentClass = 'bg-warning';
            else if (paymentStatus === 'Cancelled') paymentClass = 'bg-danger';
            $("#modal_payment_status_order").text(paymentStatus).removeClass().addClass(`badge ${paymentClass}`);
            
            // Set order status badge
            let orderStatus = data.order.status || 'N/A';
            let orderClass = 'bg-warning';
            if (orderStatus === 'Delivered') orderClass = 'bg-success';
            else if (orderStatus === 'Cancelled') orderClass = 'bg-danger';
            else if (orderStatus === 'Pending') orderClass = 'bg-warning';
            else if (orderStatus === 'Processing') orderClass = 'bg-info';
            $("#modal_order_status_order").text(orderStatus).removeClass().addClass(`badge ${orderClass}`);
            
            // Build items table
            let tableData = "";
            let grandTotal = 0;
            
            if (data.items && data.items.length > 0) {
                for (let i = 0; i < data.items.length; i++) {
                    let subtotal = parseFloat(data.items[i].subtotal);
                    grandTotal += subtotal;
                    tableData += `
                        <tr>
                            <td>${data.items[i].item_type || 'N/A'}</td>
                            <td>${data.items[i].size ? data.items[i].size : 'N/A'}</td>
                            <td>${data.items[i].quantity}</td>
                            <td>${data.items[i].unit || 'pc'}</td>
                            <td>₱${parseFloat(data.items[i].unit_price || 0).toFixed(2)}</td>
                            <td>₱${subtotal.toFixed(2)}</td>
                        </tr>
                    `;
                }
                $("#order_details_tfoot").show();
                $("#grand_total_order").text("₱" + grandTotal.toFixed(2));
            } else {
                tableData = '<tr><td colspan="6" class="text-center">No items found</td></tr>';
                $("#order_details_tfoot").hide();
            }
            $("#order_details_modal_tbody").html(tableData);
            $("#orderDetailsModal").modal("show");
        } else {
            $("#order_details_modal_tbody").html('<tr><td colspan="6" class="text-center text-danger">Failed to load order details: ' + (data.error || 'Unknown error') + '</td></tr>');
            $("#orderDetailsModal").modal("show");
        }
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX Error:', textStatus, errorThrown);
        $("#order_details_modal_tbody").html('<tr><td colspan="6" class="text-center text-danger">Error loading data: ' + textStatus + '</td></tr>');
        $("#orderDetailsModal").modal("show");
    });
}