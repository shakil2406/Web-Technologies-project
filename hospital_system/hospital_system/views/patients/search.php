<?php
session_start();
if(empty($_SESSION['doctor_email'])) header('Location: ../auth/login.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Search Patients</title>
<link rel="stylesheet" href="../../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-page">
    <div class="top-navbar">
        <div class="logo">HospitalSys</div>
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="search.php" class="active">Search Patients</a></li>
            <li><a href="../../controllers/DoctorController.php?action=logout" class="logout">Logout</a></li>
        </ul>
    </div>

    <div class="main-container">
        <div class="search-section">
            <h3>Search Patients</h3>
            <input type="text" id="searchQuery" placeholder="Enter name or symptoms">
            <button id="searchBtn">Search</button>
        </div>
        <ul class="patient-list" id="searchResults"></ul>
    </div>
</div>

<script>
document.getElementById('searchBtn').addEventListener('click', function(){
    const q = document.getElementById('searchQuery').value.trim();
    if(!q) return alert('Enter search query');
    fetch('../../controllers/PatientController.php?action=search&q='+encodeURIComponent(q))
    .then(r=>r.json())
    .then(arr=>{
        let out='';
        arr.forEach(p=>{
            out+='<li>'+p.name+' &mdash; '+(p.phone||'-')+' &bull; '+(p.email||'-')+'</li>';
        });
        document.getElementById('searchResults').innerHTML=out;
    });
});
</script>
</body>
</html>
