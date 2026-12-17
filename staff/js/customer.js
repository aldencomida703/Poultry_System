function showSaveModal(id) {
    $("#savedata").modal('show');
    $("#save_id").val(id);
}
function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}
function save() {
    let lname = $("#txtlname").val();
    let fname = $("#txtfname").val();
    let mail = $("#txtemail").val();
    let contact = $("#txtcontact").val();
    let addr = $("#txtaddress").val();
    let username = $("#txtusername").val();
    let password = $("#txtpassword").val();
    let role = $("#txtrole").val();


    $.post("php/customer/save.php", {
        last_name: lname,
        first_name: fname,
        email: mail,
        contact_no: contact,
        address: addr,
        username:username,
        password: password,
        role: role
    },
        function (data) {
            alert(data);
            get_customer();
             $("#customer")[0].reset();
             $("#savedata").modal('hide');
        });
}

function get_customer() {
    $.get("php/customer/display.php", function (data) {
        let customer = JSON.parse(data);
        let table = $("#tb_customers");
        let tableData = "";
        for (let i = 0; i < customer.length; i++) {
            tableData += `<tr>
            <td>${customer[i].customer_id}</td>
            <td>${customer[i].last_name}</td>
            <td>${customer[i].first_name}</td>
            <td>${customer[i].email}</td>
            <td>${customer[i].contact_no}</td>
            <td>${customer[i].address}</td>
            <td>${customer[i].username}</td>
            <td>${customer[i].password}</td>
            <td><button onclick="showDeleteModal(${customer[i].customer_id}, ${customer[i].user_id})" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
            <button onclick="showEditModal('${customer[i].customer_id}', '${customer[i].last_name}', '${customer[i].first_name}', '${customer[i].email}', '${customer[i].contact_no}', '${customer[i].address}','${customer[i].username}','${customer[i].password}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
            </td>          
            </tr>`;
        }
        table.html(tableData);
    });
}

function showDeleteModal(customer_id, user_id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(customer_id);
    $("#delete_user_id").val(user_id);
}

function delete_customer() {
    let customer_id = $("#delete_id").val();
    let user_id = $("#delete_user_id").val();
    $.post("php/customer/delete.php", { customer_id: customer_id, user_id: user_id }, function (data) {
        alert("Customer deleted successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_customer();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
    
}

function showEditModal(id, lname, fname, email, contact, address,username,password) {
    $("#edit_id").val(id);
    $("#edit_lname").val(lname);
    $("#edit_fname").val(fname);
    $("#edit_email").val(email);
    $("#edit_contact").val(contact);
    $("#edit_address").val(address);
    $("#edit_username").val(username);
    $("#edit_password").val(password);
    $("#editdata").modal("show");
}

function updateCustomer() {
    let data = {
        customer_id: $("#edit_id").val(),
        user_id: $("#edit_id").val(),
        last_name: $("#edit_lname").val(),
        first_name: $("#edit_fname").val(),
        email: $("#edit_email").val(),
        contact_no: $("#edit_contact").val(),
        address: $("#edit_address").val(),
        username: $("#edit_username").val(),
        password: $("#edit_password").val()
        
    };
    $.post("php/customer/edit.php", data, function (data) {
        alert("Customer updated successfully!");
        document.activeElement.blur();
        $("#editdata").modal("hide");
        get_customer();
    });
}

function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
   
}
