<?php 
include "../control/cpass.php";
?>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" type="text/css" href="../css/mycs1.css">
    <!--<script src="../js/changepassjs.js"></script>-->
</head>
<body>

  <form id="updatePasswordForm" action="" method="POST">
    <div class="exp1">Change Password</div>
    <table>
        <tr>
            <td><label for="fullname" class="center">User Name</label></td>
            <td>
                <input type="text" id="fullname" class="center" name="fullname" placeholder="Enter your username">
                <p class="error-message"><?php echo $fnameError; ?></p>
            </td>
        </tr>

        <tr>
            <td><label for="oldPassword" class="center">Old Password</label></td>
            <td>
                <input type="password" id="oldPassword" class="center" name="oldPassword" placeholder="Enter old password">
                <p class="error-message"><?php echo $opassError; ?></p>
            </td>
        </tr>

        <tr>
            <td><label for="newPassword" class="center">New Password</label></td>
            <td>
                <input type="password" id="newPassword" class="center" name="newPassword" placeholder="Enter new password">
                <p class="error-message"><?php echo $npassError; ?></p>
            </td>
        </tr>

        <tr>
            <td><label for="confirmPassword" class="center">Confirm Password</label></td>
            <td>
                <input type="password" id="confirmPassword" class="center" name="confirmPassword" placeholder="Re-enter new password">
                <p class="error-message"><?php echo $cpassError; ?></p>
            </td>
        </tr>
    </table>

    <input type="submit" name="submit" id="para1" value="Submit">
    <br><br>
    <p style="color:green;"><?php echo $successMessage; ?></p>
    <strong>Back to <a href="../view/patient_login.php">Login</a></strong>
</form>


</body>
</html>
