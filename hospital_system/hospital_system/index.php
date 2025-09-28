<?php
// index.php - Hospital landing page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HospitalSys - Login</title>
    <style>
        /* Reset & body */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #4a90e2, #50e3c2);
            color: #fff;
        }

        /* Container */
        .login-container {
            background: #fff;
            color: #004aad;
            padding: 40px 35px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            text-align: center;
            width: 400px;
        }

        h1 {
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
        }

        p {
            margin-bottom: 20px;
            font-size: 16px;
        }

        /* Buttons */
        .login-btn {
            display: block;
            width: 80%;
            padding: 12px 0;
            margin: 10px auto;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            transition: background 0.3s, transform 0.2s;
        }

        .doctor-btn {
            background: #004aad;
        }

        .doctor-btn:hover {
            background: #00337f;
            transform: translateY(-2px);
        }

        .patient-btn {
            background: #28a745;
        }

        .patient-btn:hover {
            background: #1e7e34;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 500px) {
            .login-container {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Welcome to HospitalSys</h1>
        <p>Please select your login type:</p>

        <a href="views/auth/login.php" class="login-btn doctor-btn">Doctor Login</a>
        <a href="patient/view/patient_login.php" class="login-btn patient-btn">Patient Login</a>
    </div>
</body>
</html>
