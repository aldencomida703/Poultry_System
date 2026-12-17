// Stock filter state
var stockFilter = 'all';

function showSaveModal(id) {
    $("#savedata").modal('show');
    $("#save_id").val(id);
}

function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}

// Set stock filter and update UI
function setStockFilter(filter) {
    stockFilter = filter;
    
    // Update button styles
    $('#filter_all, #filter_low, #filter_very_low').removeClass('active active-low active-very-low');
    
    if (filter === 'all') {
        $('#filter_all').addClass('active');
    } else if (filter === 'low') {
        $('#filter_low').addClass('active-low');
    } else if (filter === 'very_low') {
        $('#filter_very_low').addClass('active-very-low');
    }
    
    getInventory();
}

// Show/hide fields based on item type
$(document).ready(function() {
    $('#item').on('change', function() {
        var selected = $(this).val();
        if (selected === 'Chicken') {
            $('#chicken_fields').show();
            $('#egg_fields').hide();
            $('#chicken_breed').prop('required', true);
            $('#chicken_weight').prop('required', true);
            $('#egg_size_id').prop('required', false);
        } else if (selected === 'Egg') {
            $('#chicken_fields').hide();
            $('#egg_fields').show();
            $('#chicken_breed').prop('required', false);
            $('#chicken_weight').prop('required', false);
            $('#egg_size_id').prop('required', true);
        } else {
            $('#chicken_fields').hide();
            $('#egg_fields').show();
            $('#chicken_breed').prop('required', false);
            $('#chicken_weight').prop('required', false);
            $('#egg_size_id').prop('required', false);
        }
    });
    // Trigger on load
    $('#item').trigger('change');
});

function add_inventory() {
    let items = $("#item").val();
    let qty = parseFloat($("#quantity").val()) || 0;
    let egg_size_id = $("#egg_size_id").val();
    let prices = parseFloat($("#price").val()) || 0;
    let breed = $("#chicken_breed").val();
    let weightPerChicken = parseFloat($("#chicken_weight").val()) || 0;

    if (!items) {
        alert("Please select item type");
        return;
    }

    if (items.toLowerCase() === 'egg' && !egg_size_id) {
        alert("Please select egg size for egg items");
        return;
    }

    if (items.toLowerCase() === 'chicken' && !breed) {
        alert("Please enter chicken breed");
        return;
    }

    if (items.toLowerCase() === 'chicken' && (!weightPerChicken || weightPerChicken <= 0)) {
        alert("Please enter weight per chicken");
        return;
    }

    if (!qty || qty <= 0) {
        alert("Please enter a valid quantity");
        return;
    }

    if (!prices || prices <= 0) {
        alert("Please enter a valid price");
        return;
    }

    $.post("php/inventory/save.php", {
        item_type: items,
        quantity_available: qty,
        egg_size_id: egg_size_id,
        price: prices,
        breed: breed,
        weight_per_chicken: weightPerChicken
    }, function(data) {
        try {
            let res = JSON.parse(data);
            alert(res.msg || data);
            getInventory();
            $("#inventory")[0].reset();
            $("#savedata").modal('hide');
            $('#item').trigger('change');
        } catch(e) {
            alert(data);
        }
    });
}

function getInventory() {
    // Get filter values
    let filterType = $("#filter_type").val();
    let searchValue = $("#search_input").val().toLowerCase();
    
    $.post("php/inventory/display.php", {
        filter_type: filterType,
        stock_filter: stockFilter,
        search: searchValue
    }, function(data) {
        let res = JSON.parse(data);
        let inventory = res.inventory;
        let sizes = res.sizes;
        let table = $("#tb_inventory");
        let tableContent = "";

        for (let i = 0; i < inventory.length; i++) {
            let sizeDisplay = inventory[i].size || 'Block';
            let breedDisplay = inventory[i].breed || '-';
            let unitDisplay = inventory[i].unit || 'pc';
            let weightDisplay = inventory[i].weight_kg ? parseInt(inventory[i].weight_kg) : '-';
            
            // Check for low stock
            let qty = parseFloat(inventory[i].quantity_available) || 0;
            let rowClass = '';
            let stockBadge = '';
            
            if (inventory[i].item_type === 'Chicken' || inventory[i].item_type === 'Egg') {
                if (qty <= 5 && qty > 0) {
                    rowClass = 'very-low-stock';
                    stockBadge = ' <span class="stock-badge badge-very-low"><i class="bi bi-exclamation-circle"></i> Very Low</span>';
                } else if (qty <= 10 && qty > 0) {
                    rowClass = 'low-stock';
                    stockBadge = ' <span class="stock-badge badge-low"><i class="bi bi-exclamation-triangle"></i> Low</span>';
                }
            }
            
            tableContent += `<tr class="${rowClass}">
                <td>${i + 1}</td>
                <td>${inventory[i].item_type}</td>
                <td>${breedDisplay}</td>
                <td>${weightDisplay}</td>
                <td>${sizeDisplay}</td>
                <td>${inventory[i].quantity_available} ${stockBadge}</td>
                <td>${unitDisplay}</td>
                <td>₱${parseFloat(inventory[i].price).toFixed(2)}</td>
                <td>
                    <button onclick="showDeleteModal('${inventory[i].inventory_id}')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    <button onclick="showEditModal('${inventory[i].inventory_id}','${inventory[i].item_type}','${inventory[i].quantity_available}','${inventory[i].unit}','${inventory[i].egg_size_id || ''}','${inventory[i].price}','${inventory[i].breed || ''}','${inventory[i].weight_kg || ''}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
                </td>                  
            </tr>`;
        }

        table.html(tableContent);
        let options = '<option value="">Select Egg Size</option>';
        for (let i = 0; i < sizes.length; i++) {
            options += `<option value="${sizes[i].egg_size_id}">
                        ${sizes[i].size}
                        </option>`;
        }
        $("#egg_size_id").html(options);
        $("#edit_size").html(options);
    });
}

function showDeleteModal(id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
}

function delete_inventory() {
    let id = $("#delete_id").val();
    if (!confirm("Are you sure you want to delete this item?")) return;
    
    $.post("php/inventory/delete.php", { inventory_id: id }, function(data) {
        alert("Item deleted successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        getInventory();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
}

function showEditModal(id, item, qty, unit, size, price, breed, weight) {
    $("#edit_id").val(id);
    $("#edit_item").val(item);
    $("#edit_unit").val(unit);
    $("#edit_quantity").val(qty);
    $("#edit_size").val(size);
    $("#edit_price").val(price);
    
    // Handle chicken fields in edit
    if (item.toLowerCase() === 'chicken') {
        $("#edit_chicken_fields").show();
        $("#edit_breed").val(breed || 'Mixed');
        $("#edit_weight").val(weight || 1);
    } else {
        $("#edit_chicken_fields").hide();
    }
    
    $("#editdata").modal("show");
}

function updateItem() {
    let data = {
        inventory_id: $("#edit_id").val(),
        item_type: $("#edit_item").val(),
        quantity_available: $("#edit_quantity").val(),
        unit: $("#edit_unit").val(),
        egg_size_id: $("#edit_size").val(),
        price: $("#edit_price").val(),
        breed: $("#edit_breed").val() || 'Mixed',
        weight_per_chicken: $("#edit_weight").val() || 1
    };

    if (data.item_type.toLowerCase() === 'egg' && !data.egg_size_id) {
        alert("Please select egg size for egg items");
        return;
    }

    if (data.item_type.toLowerCase() === 'chicken' && !data.breed) {
        alert("Please enter chicken breed");
        return;
    }

    $.post("php/inventory/edit.php", data, function(data) {
        alert("Item updated successfully!");
        document.activeElement.blur();
        $("#editdata").modal("hide");
        getInventory();
    });
}

function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
}