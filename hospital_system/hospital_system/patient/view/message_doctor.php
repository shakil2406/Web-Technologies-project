<?php 
include "../control/mdoctor.php";
?>
<html>
<head>
    <title>Send Message to Doctor</title>
    <link rel="stylesheet" type="text/css" href="../css/mycs1.css">
    <!--<script src="../js/messagedoctorjs.js"></script>-->

</head>
<body>

    <form id="sendMessageForm" action="" method="POST">
        <div class="exp1">Send Message to Doctor</div>
        <table>
            <tr>
                <td><label for="patientName" class="center">Patient Name</label></td>
                <td><input type="text" id="patientName" class="center" name="patientName" placeholder="Enter your name"><p id ="fnameErrorr" class="error-message"><?php echo $fnameError ;?></td>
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
                    <p id ="dnameErrorr" class="error-message"><?php echo $dnameError ;?></p>
                </td>
            </tr>

            <tr>
                <td><label for="message" class="center">Message</label></td>
                <td>
                    <textarea id="message" class="center" name="message" placeholder="Write your message"></textarea><p id ="messageErrorr" class="error-message"><?php echo $messageError ;?></p>
                </td>
            </tr>
        </table>

        <input type="submit" name="sendMessage" id="para1" value="Send Message">
        <br><br>
        <strong>Back to <a href="../view/patient_login.php">Login</a></strong>
    </form>

</body>
</html>
