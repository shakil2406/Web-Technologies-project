<?php
session_start();
if (empty($_SESSION['doctor_email'])) {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Doctor Profile</title>
    <link rel="stylesheet" href="../../public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="profile-page">
    <div class="profile-container">
        <h2>My Profile</h2>
        <div id="msg"></div>

        <div class="profile-picture" id="profilePicWrap"></div>

        <form id="profileForm" enctype="multipart/form-data">
            <label>Name</label>
            <input type="text" name="name" id="name">

            <label>Email (readonly)</label>
            <input type="email" name="email" id="email" readonly>

            <label>Phone</label>
            <input type="text" name="phone" id="phone">

            <label>Gender</label>
            <select name="gender" id="gender">
                <option value="">Select</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label>Specialization</label>
            <select name="specialization" id="specialization">
                <option value="">Select Specialization</option>
                <option value="Dermatologists">Dermatologists</option>
                <option value="Endocrinologists">Endocrinologists</option>
                <option value="Gastroenterologists">Gastroenterologists</option>
                <option value="Neurologists">Neurologists</option>
                <option value="Gynecologists">Gynecologists</option>
            </select>

            <label>Change Profile Picture</label>
            <input type="file" name="profile_pic" id="profile_pic">

            <input type="submit" value="Update Profile">
        </form>

        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</div>

<script>
/* Helper to show messages */
function showMsg(text, type='info') {
    var el = document.getElementById('msg');
    el.innerHTML = '<div class="' + type + '">' + text + '</div>';
}

/* Load profile via AJAX */
function loadProfile() {
    var xhttp = new XMLHttpRequest();
    xhttp.open('GET', '../../controllers/DoctorController.php?action=get_profile', true);
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            try {
                var res = JSON.parse(this.responseText);
                if (res.status === 'success') {
                    var d = res.data;
                    document.getElementById('name').value = d.name || '';
                    document.getElementById('email').value = d.email || '';
                    document.getElementById('phone').value = d.phone || '';
                    document.getElementById('gender').value = d.gender || '';
                    document.getElementById('specialization').value = d.specialization || '';
                    var picWrap = document.getElementById('profilePicWrap');
                    picWrap.innerHTML = '<img src=\"../../public/uploads/' + (d.profile_pic || 'default.png') + '\" class="profile-img" alt="profile">';
                } else {
                    showMsg('Could not load profile', 'error');
                }
            } catch (e) {
                console.error(e);
                showMsg('Error loading profile', 'error');
            }
        }
    };
    xhttp.send();
}

/* Initial load */
loadProfile();

/* Update profile via AJAX */
document.getElementById('profileForm').addEventListener('submit', function(e){
    e.preventDefault();

    var name = document.getElementById('name').value.trim();
    if (!name) { showMsg('Name is required', 'error'); return; }

    var fd = new FormData(this);
    var xhttp = new XMLHttpRequest();
    xhttp.open('POST', '../../controllers/DoctorController.php?action=update_profile', true);
    xhttp.onreadystatechange = function(){
        if (this.readyState === 4) {
            try {
                var res = JSON.parse(this.responseText);
                if (res.status === 'success') {
                    showMsg(res.message, 'success');
                    loadProfile();
                } else {
                    showMsg(res.message, 'error');
                }
            } catch(e) {
                console.error(e);
                showMsg('Unexpected server response', 'error');
            }
        }
    };
    xhttp.send(fd);
});
</script>
</body>
</html>
