function showSaveModal(id) {
    $("#savedata").modal('show');
    $("#save_id").val(id);
}

function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}

function save() {
    let brd = $("#txtbreed").val();
    let qty = $("#txtquantity").val();
    let weight = $("#txtweight").val();
    let price = $("#txtprice").val();
    let sts = $("#txtstatus").val();

    if (!weight || weight <= 0) {
        alert("Please enter a valid weight in kilograms");
        return;
    }
    if (sts === "Sale" && (!price || price <= 0)) {
        alert("Please enter a valid price per kilogram for Sale status");
        return;
    }

    $.post("php/chicken/save.php", {
        breed: brd,
        quantity: qty,
        weight: weight,
        price: price,
        status: sts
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

function get_chicken() {
    $.get("php/chicken/display.php", function(data) {
        let chicken = JSON.parse(data);
        let table = $("#tb_chicken");
        let tableData = "";
        for (let i = 0; i < chicken.length; i++) {
            tableData += `<tr>
                <td>${chicken[i].chicken_id}</td>
                <td>${chicken[i].breed}</td>
                <td>${chicken[i].quantity}</td>
                <td>${chicken[i].weight_kg} kg</td>
                <td>${chicken[i].status}</td>
                <td>
                    <button onclick="showDeleteModal(${chicken[i].chicken_id})" class="btn btn-danger btn-sm me-1"><i class="bi bi-trash"></i></button>
                    <button onclick="showEditModal('${chicken[i].chicken_id}', '${chicken[i].breed}', '${chicken[i].quantity}', '${chicken[i].weight_kg}', '${chicken[i].status}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
                  </td>
              </td>`;
        }
        table.html(tableData);
    });
}

function showDeleteModal(id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
}

function delete_chicken() {
    let id = $("#delete_id").val();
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

function showEditModal(id, breed, quantity, weight, status) {
    $("#edit_id").val(id);
    $("#edit_breed").val(breed);
    $("#edit_quantity").val(quantity);
    $("#edit_weight").val(weight);
    $("#edit_status").val(status);
    
   
    if (status === "Sale") {
        $.post("php/chicken/get_price.php", { chicken_id: id }, function(data) {
            let res = JSON.parse(data);
            if (res.price) {
                $("#edit_price").val(res.price);
            }
        });
    }
    
    $("#editdata").modal("show");
}

function updateChicken() {
    let price = $("#edit_price").val();
    let status = $("#edit_status").val();
    
    if (status === "Sale" && (!price || price <= 0)) {
        alert("Please enter a valid price per kilogram for Sale status");
        return;
    }
    
    let data = {
        chicken_id: $("#edit_id").val(),
        breed: $("#edit_breed").val(),
        quantity: $("#edit_quantity").val(),
        weight: $("#edit_weight").val(),
        price: price,
        status: status
    };
    
    $.post("./php/chicken/edit.php", data, function(data) {
        let res = JSON.parse(data);
        alert(res.msg);
        document.activeElement.blur();
        $("#editdata").modal("hide");
        get_chicken();
    });
}

function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
}