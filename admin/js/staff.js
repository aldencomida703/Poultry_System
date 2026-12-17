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

    $.post("php/staff/save.php", {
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
            get_staff();
             $("#staff")[0].reset();
             $("#savedata").modal('hide');
        });
}

function get_staff() {
    $.get("php/staff/display.php", function (data) {
        let staff = JSON.parse(data);
        let table = $("#tb_staff");
        let tableData = "";     
        for (let i = 0; i < staff.length; i++) {
            tableData += `<tr>
            <td>${staff[i].staff_id}</td>
            <td>${staff[i].last_name}</td>
            <td>${staff[i].first_name}</td>
            <td>${staff[i].email}</td>
            <td>${staff[i].contact_no}</td>
            <td>${staff[i].address}</td>
            <td>${staff[i].username}</td>
            <td>${staff[i].password}</td>
            <td><button onclick="showDeleteModal(${staff[i].staff_id}, ${staff[i].user_id})" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
            <button onclick="showEditModal('${staff[i].staff_id}', '${staff[i].last_name}', '${staff[i].first_name}', '${staff[i].email}', '${staff[i].contact_no}', '${staff[i].address}','${staff[i].username}','${staff[i].password}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
            </td>          
            </tr>`;
        }
        table.html(tableData);
    });
}

function showDeleteModal(id,user_id) {
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
    $("#delete_user_id").val(user_id);
}

function delete_staff() {
    let id = $("#delete_id").val();
    let user_id = $("#delete_user_id").val();
    $.post("php/staff/delete.php", { staff_id: id, user_id: user_id}, function (data) {
        alert("Staff deleted successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_staff();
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

function updateStaff() {
    let data = {
        staff_id: $("#edit_id").val(),
        user_id: $("#edit_id").val(),
        last_name: $("#edit_lname").val(),
        first_name: $("#edit_fname").val(),
        email: $("#edit_email").val(),
        contact_no: $("#edit_contact").val(),
        address: $("#edit_address").val(),
        username: $("#edit_username").val(),
        password: $("#edit_password").val()
    };
    $.post("php/staff/edit.php", data, function (data) {
        alert("Staff updated successfully!");
        document.activeElement.blur();
        $("#editdata").modal("hide");
        get_staff();
    });
}

function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
   
}
