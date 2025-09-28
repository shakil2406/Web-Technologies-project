<?php
session_start();
if(empty($_SESSION['doctor_email'])) header('Location: ../auth/login.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Generate Reports</title>
<link rel="stylesheet" href="../../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-page">
    <div class="top-navbar">
        <div class="logo">HospitalSys</div>
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="generate.php" class="active">Reports</a></li>
            <li><a href="../../controllers/DoctorController.php?action=logout" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="main-container">
        <h2>Generate Reports</h2>
        <p>Reports generation page (sample)</p>
        <button onclick="alert('Report generated!')">Generate PDF</button>
    </div>
</div>
</body>
</html>
