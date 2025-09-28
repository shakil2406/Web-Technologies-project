<?php 
include "../control/bappoint.php";
?>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" type="text/css" href="../css/mycs1.css">
   <!-- <script src="../js/bookappointjs.js"></script>-->
</head>
<body>

    <form id="appointmentForm" action="" method="POST" enctype="multipart/form-data">
        <div class="exp1">Book an Appointment</div>
        <table>
            <tr>
                <td><label for="patientName" class="center">Patient Name</label></td>
                <td><input type="text" id="patientName" class="center" name="patientName" placeholder="Enter patient name"><p id ="fnameErrorr" class="error-message"><?php echo $fnameError; ?></p></td>
            </tr>

            <tr>
                <td><label for="doctorName" class="center">Select Doctor</label></td>
                <td>
                    <select id="doctorName" name="doctorName" class="center">
                        <option value="" disabled selected>Select a doctor</option>
                        <option value="Dr. Rahman - Cardiology">Dr. Rahman - Cardiology</option>
                        <option value="Dr. Karim - Dermatology">Dr. Karim - Dermatology</option>
                        <option value="Dr. Ali - Pediatrics">Dr. Ali - Pediatrics</option>
                        <option value="Dr. Sultana - Orthopedics">Dr. Sultana - Orthopedics</option>
                        <option value="Dr. Hossain - Neurology">Dr. Hossain - Neurology</option>
                    </select>
                    <p id="specialError" class="error-message"><?php echo $specialError; ?></p>
                </td>
            </tr>

            <tr>
                <td><label for="appointmentDate" class="center">Appointment Date</label></td>
                <td><input type="date" id="appointmentDate" class="center" name="appointmentDate"><p id="appointError" class="error-message"><?php echo $appointError; ?></p></td>
            </tr>

            <tr>
                <td><label for="reason" class="center">Reason</label></td>
                <td>
                    <textarea id="reason" class="center" name="reason" placeholder="Write the reason for appointment"></textarea><p id="reasonError" class="error-message"><?php echo $reasonError; ?></p>
                </td>
            </tr>
        </table>

        <input type="submit" name="bookAppointment" id="para1" value="Book Appointment">
        <br><br>
        <strong>Back to <a href="../view/patient_login.php">Dashboard</a></strong>
    </form>

</body>
</html>
