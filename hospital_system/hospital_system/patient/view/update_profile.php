<?php 
include "../control/uprofile.php";
?>
<html>
<head>
    <title>Update Profile</title>
    <link rel="stylesheet" type="text/css" href="../css/mycs1.css">
   <!--<script src="../js/updateprofilejs.js"></script>-->
</head>
<body>

    <form id="updateProfileForm" action="" method="POST" enctype="multipart/form-data">
        <div class="exp1">Update Profile</div>
        <table>
            <tr>
                <td><label for="fullname" class="center">Full Name</label></td>
                <td><input type="text" id="fullname" class="center" name="fullname" placeholder="Enter your full name"><p id ="fnameErrorr" class="error-message"><?php echo $fnameError; ?></td>
            </tr>

            <tr>
                <td><label for="email" class="center">Email</label></td>
                <td><input type="email" id="email" class="center" name="email" placeholder="Enter your email"><p id ="classErrorr" class="error-message"><?php echo $classError; ?></td>
            </tr>

            <tr>
                <td><label for="address" class="center">Address</label></td>
                <td><input type="text" id="address" class="center" name="address" placeholder="Enter your address"><p id ="addresserror" class="error-message"><?php echo $addressError; ?></td>
            </tr>

            <tr>
                <td><label for="gender" class="center">Gender</label></td>
                <td>
                    <input type="radio" id="male" name="gender" value="Male">
                    <label for="male">Male</label>
                    <input type="radio" id="female" name="gender" value="Female">
                    <label for="female">Female</label>
                    <input type="radio" id="other" name="gender" value="Other">
                    <label for="other">Other</label>
                    <p id="genderError" class="error-message"><?php echo $genderError; ?></p>
                </td>
            </tr>

            <tr>
                <td><label for="medicalInfo" class="center">Medical Information</label></td>
                <td>
                    <textarea id="medicalInfo" class="center" name="medicalInfo" placeholder="Update medical info"></textarea><p id="medicalInfoError" class="error-message"><?php echo $medicalInfoError; ?></p>
                </td>
            </tr>
        </table>

        <input type="submit" name="updateProfile" id="para1" value="Update Profile">
        <br><br>
        <strong>Back to <a href="../view/patient_login.php">Login</a></strong>
    </form>

</body>
</html>
