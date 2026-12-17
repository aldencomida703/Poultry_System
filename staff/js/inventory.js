function showSaveModal(id) {
    $("#savedata").modal('show');
    $("#save_id").val(id);
}
function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}
function add_inventory() {
    let items = $("#item").val();
    let qty =$("#quantity").val();
    let units = $("#unit").val();
    let egg_size_id = $("#egg_size_id").val();
    let prices = $("#price").val();

    if (items.toLowerCase() === 'egg' && !egg_size_id) {
        alert("Please select egg size for egg items");
        return;
    }

    $.post("php/inventory/save.php", {
        item_type: items,
        quantity_available:qty,
        unit: units,
        egg_size_id: egg_size_id,
        price: prices
    },
        function (data) {
            alert(data);
            getInventory();
            $("#inventory")[0].reset();
            $("#savedata").modal('hide');
        }
    );
}
function getInventory() {
    $.get("php/inventory/display.php", function (data) {
        let res = JSON.parse(data);
        let inventory = res.inventory;
        let sizes = res.sizes;
        let table = $("#tb_inventory");
        let tableContent = "";

        for (let i = 0; i < inventory.length; i++) {
            tableContent += `<tr>
                    <td>${inventory[i].inventory_id}</td>
                    <td>${inventory[i].item_type}</td>
                    <td>${inventory[i].size}</td>
                    <td>${inventory[i].quantity_available}</td>
                    <td>${inventory[i].unit}</td>
                    <td>${inventory[i].price}</td>
                    <td>
                    <button onclick="showDeleteModal('${inventory[i].inventory_id}')"class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    <button onclick="showEditModal('${inventory[i].inventory_id}','${inventory[i].item_type}','${inventory[i].quantity_available}','${inventory[i].unit}','${inventory[i].egg_size_id}','${inventory[i].price}')"class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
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
    $.post("php/inventory/delete.php", { inventory_id: id }, function (data) {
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

function showEditModal(id, item,qty, unit, size, price) {
    $("#edit_id").val(id);
    $("#edit_item").val(item);
    $("#edit_unit").val(unit);
    $("#edit_quantity").val(qty);
    $("#edit_size").val(size);
    $("#edit_price").val(price);
    $("#editdata").modal("show");
}

function updateItem() {
    let data = {
        inventory_id: $("#edit_id").val(),
        item_type: $("#edit_item").val(),
        quantity_available: $("#edit_quantity").val(),
        unit: $("#edit_unit").val(),
        egg_size_id: $("#edit_size").val(),
        price: $("#edit_price").val()

    };

    if (data.item_type.toLowerCase() === 'egg' && !data.egg_size_id) {
        alert("Please select egg size for egg items");
        return;
    }

    $.post("php/inventory/edit.php", data, function (data) {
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





