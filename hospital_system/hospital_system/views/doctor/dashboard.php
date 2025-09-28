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
<title>Doctor Dashboard</title>
<link rel="stylesheet" href="../../public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Modern dashboard tweaks */
.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin: 20px 0;
}

.card {
    flex: 1 1 250px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.card-icon {
    font-size: 2.5rem;
    color: #004aad;
    margin-bottom: 15px;
}

.search-section input[type="text"] {
    width: 70%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-right: 10px;
}

.search-section button {
    padding: 10px 15px;
    background: #004aad;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

.search-section button:hover {
    background: #00337f;
}

.patient-list {
    list-style: none;
    padding-left: 0;
}

.patient-list li {
    padding: 10px 12px;
    background: #f5f8ff;
    margin-bottom: 8px;
    border-radius: 8px;
}
</style>
</head>
<body>
<div class="dashboard-page">
    <!-- Navbar -->
    <div class="top-navbar">
        <div class="logo">HospitalSys</div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="../patients/list.php">Patients</a></li>
            <li><a href="../appointments/manage.php">Appointments</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="../../controllers/DoctorController.php?action=logout" class="logout">Logout</a></li>
        </ul>
    </div>

    <!-- Main -->
    <div class="main-container">
        <header>
            <h1 id="welcome">Welcome, ...</h1>
            <p class="email" id="emailLine">Logged in as: ...</p>
        </header>

        <!-- Dashboard Cards -->
        <section class="cards" id="featureCards">
            <div class="card">
    <i class="fas fa-users fa-2x card-icon"></i>
    <h3>View All Patients</h3>
    <p><a href="../patients/list.php">See a list of registered patients</a></p>
</div>
<div class="card">
    <i class="fas fa-search fa-2x card-icon"></i>
    <h3>Search Patient</h3>
    <p><a href="../patients/search.php">Search by name or symptoms</a></p>
</div>
<div class="card">
    <i class="fas fa-notes-medical fa-2x card-icon"></i>
    <h3>Update Patient Info</h3>
    <p><a href="../patients/update.php">Add notes / update medical history</a></p>
</div>
<div class="card">
    <i class="fas fa-calendar-check fa-2x card-icon"></i>
    <h3>Appointment Management</h3>
    <p><a href="../appointments/manage.php">View & manage appointments</a></p>
</div>
<div class="card">
    <i class="fas fa-envelope fa-2x card-icon"></i>
    <h3>Notifications / Messages</h3>
    <p><a href="../messages/list.php">View messages from patients</a></p>
</div>
<div class="card">
    <i class="fas fa-file-medical-alt fa-2x card-icon"></i>
    <h3>Generate Patient Reports</h3>
    <p><a href="../reports/generate.php">Generate reports</a></p>
</div>

        </section>

        <hr>

        <!-- AJAX Search -->
        <section class="search-section">
            <h3>Search Patients (AJAX)</h3>
            <input type="text" id="searchQuery" placeholder="Enter patient name or symptoms...">
            <button id="searchBtn">Search</button>
            <div id="searchResults" style="margin-top:16px"></div>
        </section>
    </div>
</div>

<script>
// Fetch doctor summary
(function loadDoctorSummary() {
    var xhttp = new XMLHttpRequest();
    xhttp.open('GET', '../../controllers/DoctorController.php?action=get_profile', true);
    xhttp.onreadystatechange = function() {
        if(this.readyState === 4 && this.status === 200){
            try{
                var res = JSON.parse(this.responseText);
                if(res.status === 'success'){
                    document.getElementById('welcome').textContent = 'Welcome, ' + (res.data.name || 'Doctor');
                    document.getElementById('emailLine').textContent = 'Logged in as: ' + (res.data.email || '');
                }
            } catch(e){
                console.error('Error parsing profile JSON', e);
            }
        }
    };
    xhttp.send();
})();

// AJAX patient search
document.getElementById('searchBtn').addEventListener('click', function() {
    var query = document.getElementById('searchQuery').value.trim();
    if(query.length < 2){
        document.getElementById('searchResults').innerHTML = '<p>Please enter at least 2 characters.</p>';
        return;
    }
    var xhttp = new XMLHttpRequest();
    xhttp.open('GET', '../../controllers/PatientController.php?action=search&q=' + encodeURIComponent(query), true);
    xhttp.onreadystatechange = function(){
        if(this.readyState === 4 && this.status === 200){
            try{
                var patients = JSON.parse(this.responseText);
                var html = '';
                if(!patients || patients.length === 0){
                    html = '<p>No patients found.</p>';
                } else {
                    html = '<ul class="patient-list">';
                    patients.forEach(function(p){
                        html += '<li><strong>' + (p.name || '-') + '</strong> &mdash; ' + (p.phone || '-') + ' &bull; ' + (p.email || '-') + '</li>';
                    });
                    html += '</ul>';
                }
                document.getElementById('searchResults').innerHTML = html;
            } catch(e){
                console.error(e);
                document.getElementById('searchResults').innerHTML = '<p>Error parsing response.</p>';
            }
        }
    };
    xhttp.send();
});
</script>
</body>
</html>
