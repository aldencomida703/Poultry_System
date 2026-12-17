function showSaveModal(id) {
    $("#savedata").modal('show');
    $("#save_id").val(id);
}
function closeSave() {
    document.activeElement.blur();
    $("#savedata").modal('hide');
}

function add_size(){
    let sizes=$("#txt_size").val();
    let prices=$("#txt_price").val();
    let des=$("#txt_des").val();

        $.post("php/size/save.php",{
            size:sizes,
            price:prices,
            description:des},
            function(data){
                alert(data);
                get_size(); 
                $("#size")[0].reset();
                $("#savedata").modal('hide');
        });
}
function get_size(){
    $.get("php/size/display.php",function(data){
        let size=JSON.parse(data);
        let table=$("#tb_size");
        let tableData="";
        for(let i=0;i<size.length;i++){
            tableData +=`<tr>
            <td>${size[i].egg_size_id}</td>
            <td>${size[i].size}</td>
            <td>${size[i].description}</td>
            <td><button onclick="showDeleteModal(${size[i].egg_size_id})" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
            <button onclick="showEditModal(${size[i].egg_size_id}, '${size[i].size}', '${size[i].description}')" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></button>
            </td>                
            </tr>`;

        }
        table.html(tableData);
    });
}
function showDeleteModal(id){
    $("#deletedata").modal('show');
    $("#delete_id").val(id);
    
}

function delete_size(){
    let id = $("#delete_id").val();
    $.post("php/size/delete.php", {egg_size_id: id}, function(data){
        alert("Deleted Successfully!");
        document.activeElement.blur();
        $("#deletedata").modal("hide");
        get_size();
    });
}

function closeDelete() {
    document.activeElement.blur();
    $("#deletedata").modal('hide');
    
}

function showEditModal(id, size, des){
    $("#edit_id").val(id);
    $("#edit_size").val(size);
    $("#edit_des").val(des);
    $("#editdata").modal("show");
}

function updateSize(){
    let data = {
        egg_size_id: $("#edit_id").val(),
        size:$("#edit_size").val(),
        description:$("#edit_des").val(),
       
    };
    $.post("php/size/edit.php",data, function(data){
        alert("Updated Successfully!");
        document.activeElement.blur();
        $("#editdata").modal("hide");
        get_size();
    });
}
function closeEdit() {
    document.activeElement.blur();
    $("#editdata").modal('hide');
   
}