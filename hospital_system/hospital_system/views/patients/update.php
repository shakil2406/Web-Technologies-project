<?php
session_start();
if(empty($_SESSION['doctor_email'])) header('Location: ../auth/login.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Update Patient</title>
<link rel="stylesheet" href="../../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-page">
    <div class="top-navbar">
        <div class="logo">HospitalSys</div>
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="update.php" class="active">Update Patient</a></li>
            <li><a href="../../controllers/DoctorController.php?action=logout" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="main-container">
        <h2>Update Patient</h2>
        <div id="msg"></div>
        <form id="updateForm">
            <input type="hidden" name="id" id="patientId">
            <label>Name</label><input type="text" name="name" id="name">
            <label>Email</label><input type="email" name="email" id="email">
            <label>Phone</label><input type="text" name="phone" id="phone">
            <label>Symptoms</label><input type="text" name="symptoms" id="symptoms">
            <input type="submit" value="Update">
        </form>
    </div>
</div>

<script>
function showMsg(msg,type='info'){
    document.getElementById('msg').innerHTML='<div class="'+type+'">'+msg+'</div>';
}

// Load first patient for demo
fetch('../../controllers/PatientController.php?action=list')
.then(r=>r.json())
.then(arr=>{
    if(arr.length>0){
        const p=arr[0];
        document.getElementById('patientId').value=p.id;
        document.getElementById('name').value=p.name;
        document.getElementById('email').value=p.email;
        document.getElementById('phone').value=p.phone;
        document.getElementById('symptoms').value=p.symptoms;
    }
});

document.getElementById('updateForm').addEventListener('submit', function(e){
    e.preventDefault();
    const fd=new FormData(this);
    fetch('../../controllers/PatientController.php?action=update',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(res=>{
        showMsg(res.message,res.status);
    });
});
</script>
</body>
</html>
