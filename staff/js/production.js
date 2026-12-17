function showSaveModal(id) {
    $("#savedata").modal('show');
    $("#save_id").val(id);
}
function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}

function add_egg(){
    let egg_size_id = $("#egg_size_id").val();
    let qty=$("#number_quantity").val();
    let dates=$("#date_date").val();
    let notes=$("#txt_notes").val();

        $.post("php/production/save.php",{
            egg_size_id: egg_size_id,
            quantity: qty,
            date:dates,
            note: notes},
            function(data){
                alert(data);
                get_egg(); 
                $("#egg")[0].reset();
                $("#savedata").modal('hide');
        });
}
function get_egg(){
    $.get("php/production/display.php",function(data){
        let res = JSON.parse(data);
        let egg = res.egg;
        let sizes = res.sizes;
        let table=$("#tb_egg");
        let tableData="";
        for(let i=0;i<egg.length;i++){
            tableData +=`<tr>
            <td>${egg[i].egg_id}</td>
            <td>${egg[i].size_name}</td>
            <td>${egg[i].quantity}</td>
            <td>${egg[i].date_collected}</td>
            <td>${egg[i].note}</td>
            <td><button onclick="showDeleteModal(${egg[i].egg_id})" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
            <button onclick="showEditModal(${egg[i].egg_id},'${egg[i].egg_size_id}', '${egg[i].quantity}', '${egg[i].date_collected}', '${egg[i].note}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
            </td>                
            </tr>`;

        }
        table.html(tableData);
        let options = '<option value="">Select Egg Size</option>';
        for(let i=0;i<sizes.length;i++){
            options += `<option value="${sizes[i].egg_size_id}">
                        ${sizes[i].size}
                        </option>`;
        }
        $("#egg_size_id").html(options);
        $("#edit_size").html(options);
    });
}
function showDeleteModal(id){
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
    
}

function delete_egg_production(){
    let id = $("#delete_id").val();
    $.post("php/production/delete.php", {egg_id: id}, function(data){
        alert("Egg production deleted successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_egg();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
    
}

function showEditModal(id,size_id, qty, date, note){
    $("#edit_id").val(id);
    $("#edit_size").val(size_id);
    $("#edit_qty").val(qty);
    $("#edit_date").val(date);
    $("#edit_note").val(note);
    $("#editdata").modal("show");
}

function updateEgg(){
    let data = {
        egg_id: $("#edit_id").val(),
        egg_size_id:$("#edit_size").val(),
        quantity:$("#edit_qty").val(),
        date_collected:$("#edit_date").val(),
        note: $("#edit_note").val()
    };
    $.post("php/production/edit.php",data, function(data){
        alert("Egg production updated successfully!");
        document.activeElement.blur();
        $("#editdata").modal("hide");
        get_egg();
    });
}
function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
   
}