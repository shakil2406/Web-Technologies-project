<?php
session_start();
if(empty($_SESSION['doctor_email'])) header('Location: ../auth/login.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Patients List</title>
<link rel="stylesheet" href="../../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-page">
    <div class="top-navbar">
        <div class="logo">HospitalSys</div>
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="list.php" class="active">Patients</a></li>
            <li><a href="../../controllers/DoctorController.php?action=logout" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="main-container">
        <h2>Patients List</h2>
        <ul class="patient-list" id="patientList"></ul>
    </div>
</div>
<script>
fetch('../../controllers/PatientController.php?action=list')
.then(r=>r.json())
.then(arr=>{
    let out='';
    arr.forEach(p=>{
        out+='<li>'+p.name+' &mdash; '+(p.phone||'-')+' &bull; '+(p.email||'-')+'</li>';
    });
    document.getElementById('patientList').innerHTML=out;
});
</script>
</body>
</html>
