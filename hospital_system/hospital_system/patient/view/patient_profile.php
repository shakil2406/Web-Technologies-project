<?php
include "../control/profile_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile</title>
    <style>
        /* ---------- General Styles ---------- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #004aad;
            margin-top: 40px;
        }
        .welcome {
            text-align: center;
            font-size: 18px;
            margin: 20px 0;
            color: #333;
        }
        /* ---------- Container ---------- */
        .container {
            width: 80%;
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
        }
        /* ---------- Buttons ---------- */
        .btn {
            display: inline-block;
            margin: 10px 15px;
            padding: 12px 25px;
            font-size: 16px;
            color: #fff;
            background-color: #004aad;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s, transform 0.2s;
        }
        .btn:hover {
            background-color: #00337f;
            transform: translateY(-2px);
        }
        /* Logout button */
        .logout {
            background-color: #b00020;
        }
        .logout:hover {
            background-color: #800018;
        }
    </style>
</head>
<body>

    <h1>Online Healthcare System - Patient Profile</h1>

    <div class="container">
        <div class="welcome">
            Hello, <?php echo $_SESSION['user']; ?>
        </div>

        <!-- Buttons -->
        <a href="./appointment_history.php" class="btn">View Appointment History</a>
        <a href="./book_appoint.php" class="btn">Book Appointment</a>
        <a href="./update_profile.php" class="btn">Edit Profile</a>
        <a href="./message_doctor.php" class="btn">Messages</a>
        <a href="./srch_doctor.php" class="btn">Search Doctor</a>

        <br><br>
        <a href="../Control/logout.php" class="btn logout">Logout</a>
    </div>

</body>
</html>
