function get_chicken() {
    $.get("php/chicken/display.php", function (data) {
        let chicken = JSON.parse(data);
        let table = $("#tb_chicken");
        let tableData = "";

        if (chicken.length === 0) {
            tableData = `<tr><td colspan="7" class="text-center">No chicken records found</td></tr>`;
        } else {
            for (let i = 0; i < chicken.length; i++) {
                let priceDisplay = chicken[i].price ? "₱" + parseFloat(chicken[i].price).toFixed(2) + "/kg" : "N/A";
                
                tableData += `<tr>
                    <td>${i + 1}</td>
                    <td>${chicken[i].breed}</td>
                    <td>${chicken[i].quantity || 0}</td>
                    <td>${parseFloat(chicken[i].weight_kg)} kg</td>
                    <td>${priceDisplay}</td>
                    <td>${chicken[i].status}</td>
                    <td>
                        <button onclick="showDeleteModal(${chicken[i].chicken_id})" class="btn btn-danger btn-sm me-1"><i class="bi bi-trash"></i></button>
                        <button onclick="showEditModal('${chicken[i].chicken_id}', '${chicken[i].breed}', '${chicken[i].quantity}', '${chicken[i].weight_kg}', '${chicken[i].status}', '${chicken[i].price || ''}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
                    </td>
                </tr>`;
            }
        }
        table.html(tableData);
    });
}

function showSaveModal() {
    $('#txtbreed').val('');
    $('#txtquantity').val('');
    $('#txtweight').val('');
    $('#txtprice').val('');
    $('#txtstatus').val('Not Sale');
    $("#savedata").modal('show');
}

function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}

function save() {
    let breed = $('#txtbreed').val();
    let quantity = parseFloat($('#txtquantity').val()) || 0;
    let weightPerChicken = parseFloat($('#txtweight').val()) || 0;
    let price = parseFloat($('#txtprice').val()) || 0;
    let status = $('#txtstatus').val();

    if (!breed) {
        alert("Please enter chicken breed");
        return;
    }
    if (!quantity || quantity <= 0) {
        alert("Please enter the number of chickens");
        return;
    }
    if (!weightPerChicken || weightPerChicken <= 0) {
        alert("Please enter the weight per chicken in kg");
        return;
    }
    if (status === 'Sale' && (!price || price <= 0)) {
        alert("Please enter a valid price per kg");
        return;
    }

    $.post("php/chicken/save.php", {
        breed: breed,
        quantity: quantity,
        weight_per_chicken: weightPerChicken,
        price: price,
        status: status
    }, function(data) {
        let res = JSON.parse(data);
        alert(res.msg);
        if (res.status === "success") {
            get_chicken();
            $("#chicken")[0].reset();
            $("#savedata").modal('hide');
        }
    });
}

function showDeleteModal(id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
}

function delete_chicken() {
    let id = $("#delete_id").val();
    if (!confirm("Are you sure you want to delete this chicken?")) return;
    
    $.post("php/chicken/delete.php", { chicken_id: id }, function(data) {
        let res = JSON.parse(data);
        alert(res.msg);
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_chicken();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
}

function showEditModal(id, breed, quantity, weight, status, price) {
    $("#edit_id").val(id);
    $("#edit_breed").val(breed);
    $("#edit_quantity").val(quantity);
    $("#edit_weight").val(weight);
    $("#edit_price").val(price || '');
    $("#edit_status").val(status);
    $("#editdata").modal("show");
}

function updateChicken() {
    let data = {
        chicken_id: $("#edit_id").val(),
        breed: $("#edit_breed").val(),
        quantity: parseFloat($("#edit_quantity").val()) || 0,
        weight_per_chicken: parseFloat($("#edit_weight").val()) || 0,
        price: parseFloat($("#edit_price").val()) || 0,
        status: $("#edit_status").val()
    };

    if (!data.breed) {
        alert("Please enter chicken breed");
        return;
    }
    if (!data.quantity || data.quantity <= 0) {
        alert("Please enter the number of chickens");
        return;
    }
    if (!data.weight_per_chicken || data.weight_per_chicken <= 0) {
        alert("Please enter the weight per chicken");
        return;
    }
    if (data.status === 'Sale' && (!data.price || data.price <= 0)) {
        alert("Please enter a valid price");
        return;
    }

    $.post("php/chicken/edit.php", data, function(data) {
        let res = JSON.parse(data);
        alert(res.msg);
        if (res.status === "success") {
            document.activeElement.blur();
            $("#editdata").modal("hide");
            get_chicken();
        }
    });
}

function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
}