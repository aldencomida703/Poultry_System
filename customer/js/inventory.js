let cart = [];
let allInventory = [];
let currentCategory = 'all';
let selectedPaymentMethod = 'Cash'; // Default payment method


function getInventory() {
    $.get("php/inventory/display.php", function (data) {
        try {
            let res = JSON.parse(data);
            allInventory = res.inventory || [];
            renderProducts(allInventory);
        } catch (e) {
            console.error("Error parsing inventory data:", e);
            $("#products_grid").html(`
                <div class="col-12 text-center py-5 text-danger">
                    <p>Failed to load products. Please refresh the page.</p>
                </div>
            `);
        }
    }).fail(function() {
        $("#products_grid").html(`
            <div class="col-12 text-center py-5 text-danger">
                <i class="bi bi-exclamation-triangle fs-1"></i>
                <p class="mt-2">Cannot connect to server. Please try again.</p>
            </div>
        `);
    });
}


function selectPaymentMethod(method) {

    $('.payment-option').removeClass('selected');
    

    if (method === 'cash') {
        $('#payment-cash').closest('.payment-option').addClass('selected');
        document.getElementById('payment_cash').checked = true;
        selectedPaymentMethod = 'Cash';
    } else if (method === 'gcash') {
        $('#payment-gcash').closest('.payment-option').addClass('selected');
        document.getElementById('payment_gcash').checked = true;
        selectedPaymentMethod = 'GCash';
    } else if (method === 'bank') {
        $('#payment-bank').closest('.payment-option').addClass('selected');
        document.getElementById('payment_bank').checked = true;
        selectedPaymentMethod = 'Bank Transfer';
    } else if (method === 'card') {
        $('#payment-card').closest('.payment-option').addClass('selected');
        document.getElementById('payment_card').checked = true;
        selectedPaymentMethod = 'Credit/Debit Card';
    }
}


function showMessage(message, type = 'success') {

    $('#center-popup').remove();
    
    let bgColor = type === 'success' ? '#009563' : '#dc3545';
    let icon = type === 'success' ? '✓' : '⚠️';
    
    let popupHtml = `
        <div id="center-popup" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 10000; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.5);">
            <div style="background: white; border-radius: 16px; padding: 30px 40px; min-width: 300px; max-width: 400px; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: popupScale 0.3s ease;">
                <div style="background: ${bgColor}; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <span style="font-size: 32px; color: white;">${icon}</span>
                </div>
                <p style="font-size: 18px; color: #333; margin-bottom: 25px; font-weight: 500;">${message}</p>
                <button onclick="$('#center-popup').remove()" style="background: ${bgColor}; color: white; border: none; padding: 10px 30px; border-radius: 30px; font-size: 14px; cursor: pointer; font-weight: 600;">OK</button>
            </div>
        </div>
    `;
    
    $('body').append(popupHtml);
    

    setTimeout(function() {
        $('#center-popup').fadeOut(300, function() {
            $(this).remove();
        });
    }, 2000);
}


if ($('#popup-animation-style').length === 0) {
    $('head').append(`
        <style id="popup-animation-style">
            @keyframes popupScale {
                from {
                    opacity: 0;
                    transform: scale(0.8);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
        </style>
    `);
}

function renderProducts(inventory) {
    let grid = $("#products_grid");
    let htmlContent = "";

    if (inventory.length === 0) {
        grid.html(`
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">No products found.</p>
            </div>
        `);
        return;
    }

    inventory.forEach((item, index) => {

        let icon = item.item_type.toLowerCase().includes('egg') ? '🥚' : '🐔';
        let badge = '';
        let badgeClass = '';

        if (index % 5 === 0) {
            badge = 'Hot';
            badgeClass = 'badge-hot';
        } else if (index % 7 === 0) {
            badge = 'New';
            badgeClass = 'badge-new';
        } else if (item.price < 200) {
            badge = 'Sale';
            badgeClass = 'badge-sale';
        }

        let stockClass = 'stock-in';
        let stockText = 'In Stock';
        if (item.quantity_available <= 0) {
            stockClass = 'stock-out';
            stockText = 'Out of Stock';
        } else if (item.quantity_available < 20) {
            stockClass = 'stock-low';
            stockText = 'Low Stock';
        }

        let disabled = item.quantity_available <= 0 ? 'disabled' : '';
        let btnClass = item.quantity_available <= 0 ? 'btn-secondary' : 'btn-add-cart';
        let btnText = item.quantity_available <= 0 ? 'Out of Stock' : '<i class="bi bi-cart-plus"></i> Add to Cart';

        htmlContent += `
        <div class="col-12 col-sm-6 col-lg-3 mb-4">
            <div class="product-card h-100">
                <div class="product-image">
                    ${badge ? `<span class="product-badge ${badgeClass}">${badge}</span>` : ''}
                    <div class="product-icon">${icon}</div>
                </div>
                <div class="product-body d-flex flex-column">
                    <div class="product-title">${item.item_type}</div>
                    <div class="product-meta">${item.size ? 'Size: ' + item.size : item.weight_kg + 'kg'}</div>
                    <div class="price-tag">₱${parseFloat(item.price).toFixed(2)}</div>
                    <span class="stock-status ${stockClass}">${stockText}</span>
                    <p class="product-meta">Available: ${item.quantity_available} </p>
                    
                    <div class="mt-auto">
                        <div class="qty-stepper mb-2">
                            <button type="button" onclick="stepQty('qty_${item.inventory_id}', -1, 1, ${item.quantity_available})">−</button>
                            <input type="number" id="qty_${item.inventory_id}" value="1" min="1" max="${item.quantity_available}" readonly>
                            <button type="button" onclick="stepQty('qty_${item.inventory_id}', 1, 1, ${item.quantity_available})">+</button>
                        </div>
                        <button class="${btnClass} w-100" 
                                onclick="addToCart('${item.inventory_id}', '${item.item_type.replace(/'/g, "\\'")}', ${item.price}, ${item.quantity_available})" 
                                ${disabled}>
                            ${btnText}
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
    });

    grid.html(htmlContent);
}


function stepQty(inputId, delta, min, max) {
    let input = document.getElementById(inputId);
    if (!input) return;
    let val = parseInt(input.value) || 1;
    val += delta;
    if (val < min) val = min;
    if (val > max) val = max;
    input.value = val;
}


function filterProducts() {
    let query = $("#product_search").val().toLowerCase().trim();
    applyFilters(query, currentCategory);
}


function filterByCategory(cat) {
    currentCategory = cat;
    $(".category-pill").removeClass("active");
    $(`.category-pill[data-cat="${cat}"]`).addClass("active");
    let query = $("#product_search").val().toLowerCase().trim();
    applyFilters(query, cat);
}


function applyFilters(query, cat) {
    let filtered = allInventory.filter(item => {
        let matchesSearch = item.item_type.toLowerCase().includes(query) ||
                            (item.size && item.size.toLowerCase().includes(query));
        let matchesCat = true;
        if (cat === 'egg') matchesCat = item.item_type.toLowerCase().includes('egg');
        if (cat === 'chicken') matchesCat = item.item_type.toLowerCase().includes('chicken');
        return matchesSearch && matchesCat;
    });
    renderProducts(filtered);
}


function addToCart(id, name, price, available) {
    let qty = parseInt($(`#qty_${id}`).val()) || 1;
    let maxStock = parseInt(available);

    if (qty < 1) {
        showMessage("Please enter a valid quantity.", "error");
        return;
    }
    if (qty > maxStock) {
        showMessage(`Only ${maxStock} available in stock.`, "error");
        return;
    }

    let existingItem = cart.find(item => item.id == id);
    let addedQty = qty;

    if (existingItem) {
        if ((existingItem.qty + qty) > maxStock) {
            showMessage(`Cannot add more. Only ${maxStock} available in stock.`, "error");
            return;
        }
        existingItem.qty += qty;
        addedQty = qty;
    } else {
        cart.push({
            id: id,
            name: name,
            price: parseFloat(price),
            qty: qty,
            max: maxStock
        });
    }

    updateCartUI();
    

    showMessage(`${addedQty} x ${name} added to cart!`, "success");
}

function changeQty(index, newQty) {
    let qty = parseInt(newQty);
    let item = cart[index];

    if (!item) return;

    if (qty > item.max) {
        showMessage(`Insufficient stock. Only ${item.max} available.`, "error");
        updateCartUI();
        return;
    }
    if (isNaN(qty) || qty < 1) {
        updateCartUI();
        return;
    }

    cart[index].qty = qty;
    updateCartUI();
}


function updateCartUI() {
    let cartCount = 0;
    let totalAmount = 0;
    let cartHtml = `
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th style="width: 100px;">Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>`;

    cart.forEach((item, index) => {
        let subtotal = item.qty * item.price;
        totalAmount += subtotal;
        cartCount += item.qty;
        

        let icon = item.name.toLowerCase().includes('egg') ? '🥚' : '🐔';
        
        cartHtml += `
            <tr>
                <td>
                    <span class="fs-5 me-2">${icon}</span>
                    <strong>${item.name}</strong>
                </td>
                <td>
                    <input type="number" 
                           class="form-control form-control-sm" 
                           value="${item.qty}" 
                           min="1" 
                           max="${item.max}"
                           onchange="changeQty(${index}, this.value)">
                </td>
                <td>₱${item.price.toFixed(2)}</td>
                <td><strong style="color: #009563;">₱${subtotal.toFixed(2)}</strong></td>
                <td>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>`;
    });

    cartHtml += `</tbody>`;

    if (cart.length === 0) {
        cartHtml = `
            <div class="text-center text-muted py-5">
                <i class="bi bi-cart-x fs-1"></i>
                <p class="mt-2">Your cart is empty.</p>
                <button class="btn btn-outline-success btn-sm" data-bs-dismiss="modal">Start Shopping</button>
            </div>`;
    } else {
        cartHtml += `</table>`;
    }

    $("#cart_items").html(cartHtml);
    $("#cart_count").text(cartCount);
    $("#cart_total").text(`₱${totalAmount.toFixed(2)}`);
}


function removeFromCart(index) {
    let removedItem = cart[index];
    cart.splice(index, 1);
    updateCartUI();
    if (removedItem) {
        showMessage(`${removedItem.name} removed from cart.`, "error");
    }
}


function getCart() {
    return cart;
}


function checkout() {
    if (cart.length === 0) {
        showMessage("Your cart is empty!", "error");
        return;
    }


    let paymentMethod = selectedPaymentMethod;
    

    if (!confirm(`Place order with ${paymentMethod} payment?`)) {
        return;
    }

    const placeBtn = document.querySelector('#cartModal .btn-success');
    if (!placeBtn) return;

    const originalText = placeBtn.innerHTML;
    placeBtn.disabled = true;
    placeBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';

    const formData = new FormData();
    formData.append('cart', JSON.stringify(cart));
    formData.append('payment_method', paymentMethod);

    fetch('php/inventory/place_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status, response.statusText);
        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status} - ${response.statusText}`);
        }
        return response.text();
    })
    .then(text => {
        console.log('Raw server response:', text);
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            throw new Error('Server did not return valid JSON: ' + text.substring(0, 200));
        }
        return data;
    })
    .then(data => {
        if (data.msg === 'Order placed successfully') {
            showMessage(`Order #${data.order_id} placed! Total: ₱${parseFloat(data.total_amount).toFixed(2)}`, "success");
            cart = [];
            updateCartUI();
            const modal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
            if (modal) modal.hide();
            getInventory();
        } else {
            showMessage(data.msg || 'Failed to place order', "error");
        }
    })
    .catch(err => {
        console.error('Checkout failed:', err);
        showMessage('Request failed: ' + err.message, "error");
    })
    .finally(() => {
        placeBtn.disabled = false;
        placeBtn.innerHTML = originalText || 'Place Order';
    });
}