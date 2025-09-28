

<html>
<head>
    <title>Search Doctor</title>
    <link rel="stylesheet" type="text/css" href="../css/srchd.css">
     <!--<script src="../js/srchdoctor.js"></script>-->
</head>
<body>

    <div class="exp1">Search Doctor</div>

    <!-- Search Form -->
    <form id="searchDoctorForm" action="" method="POST">
        <table>
            <tr>
                <td><label for="doctorName" class="center">Doctor Name</label></td>
                <td><input type="text" id="doctorName" class="center" name="doctorName" placeholder="Enter doctor name"> <p id ="dnameErrorr" class="error-message"></td>
            </tr>

            <tr>
                <td><label for="specialization" class="center">Specialization</label></td>
                <td>
                    <select id="specialization" name="specialization" class="center">
                        <option value="" selected>-- Select specialization --</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Dermatology">Dermatology</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="Neurology">Neurology</option>
                         <p id ="sErrorr" class="error-message"></p>
                    </select>
                </td>
            </tr>
        </table>

        <input type="submit" name="searchDoctor" id="para1" value="Search">
    </form>

    <br><br>

   
    <table border="1" cellpadding="10" cellspacing="0" class="center">
        <tr>
            <th>Doctor Name</th>
            <th>Specialization</th>
            <th>Availability</th>
            <th>Action</th>
        </tr>

        <tr>
            <td>Dr. Rahman</td>
            <td>Cardiology</td>
            <td>Mon, Wed, Fri</td>
            <td><a href="../view/book_appoint.php">Book Now</a></td>
        </tr>

        <tr>
            <td>Dr. Karim</td>
            <td>Dermatology</td>
            <td>Tue, Thu</td>
            <td><a href="../view/book_appoint.php">Book Now</a></td>
        </tr>
    </table>

    <br>
    <strong>Back to <a href="../view/appointment_history.php">Appoint History</a></strong>

</body>
</html>
