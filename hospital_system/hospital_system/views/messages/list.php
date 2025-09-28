<?php
session_start();
if(empty($_SESSION['doctor_email'])) header('Location: ../auth/login.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Messages</title>
<link rel="stylesheet" href="../../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-page">
    <div class="top-navbar">
        <div class="logo">HospitalSys</div>
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="list.php" class="active">Messages</a></li>
            <li><a href="../../controllers/DoctorController.php?action=logout" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="main-container">
        <h2>Messages</h2>
        <ul class="patient-list" id="messagesList"></ul>
    </div>
</div>

<script>
// Dummy messages for demo
const messages=[{from:'Alice', text:'Need appointment tomorrow'}, {from:'Bob', text:'Feeling unwell'}];
let out='';
messages.forEach(m=>{
    out+='<li><b>'+m.from+'</b>: '+m.text+'</li>';
});
document.getElementById('messagesList').innerHTML=out;
</script>
</body>
</html>
