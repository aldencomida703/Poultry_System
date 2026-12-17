$(document).ready(function() {
    loadProfile();
});


function loadProfile() {
    $.get("php/account/display.php", function (data) {
        let profile;
        try {
            profile = typeof data === 'object' ? data : JSON.parse(data);
        } catch (e) {
            alert('Unable to load profile. Invalid server response.');
            return;
        }

        if (profile.error) {
            alert('Error: ' + profile.error);
            return;
        }

        // Display profile
        $("#profile-lname").text(profile.last_name || '');
        $("#profile-fname").text(profile.first_name || '');
        $("#profile-email").text(profile.email || '');
        $("#profile-contact").text(profile.contact_no || '');
        $("#profile-address").text(profile.address || '');
        $("#profile-username").text(profile.username || '');

        // Populate edit form
        $("#edit_id").val(profile.customer_id || '');
        $("#edit_lname").val(profile.last_name || '');
        $("#edit_fname").val(profile.first_name || '');
        $("#edit_email").val(profile.email || '');
        $("#edit_contact").val(profile.contact_no || '');
        $("#edit_address").val(profile.address || '');
        $("#edit_username").val(profile.username || '');
        $("#edit_password").val(profile.password ||'');

    }).fail(function() {
        alert('Unable to load profile. Please try again later.');
    });
}

function editProfile() {
    $("#editModal").modal("show");
}


function updateCustomer() {
    let lname = $("#edit_lname").val().trim();
    let fname = $("#edit_fname").val().trim();
    let mail  = $("#edit_email").val().trim();
    let username = $("#edit_username").val().trim();
    let password = $("#edit_password").val().trim();

    if (!lname || !fname || !mail || !username) {
        alert('Please fill in all required fields.');
        return;
    }

    let data = {
        customer_id: $("#edit_id").val(),
        last_name: lname,
        first_name: fname,
        email: mail,
        contact_no: $("#edit_contact").val().trim(),
        address: $("#edit_address").val().trim(),
        username: username,
        password: password
    };

    $.post("php/account/edit.php", data)
        .done(function (response) {
            let res = typeof response === 'object' ? response : JSON.parse(response);
            
            if (res.success) {
                alert(res.message || 'Profile updated successfully.');
                $("#editModal").modal("hide");
                loadProfile();       
            } else {
                alert('Update failed: ' + (res.message || 'Please try again.'));
            }
        })
        .fail(function () {
            alert('Unable to update profile. Server error occurred.');
        });
}