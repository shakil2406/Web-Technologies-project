<?php 
include "../control/fpass.php";
?>
<html>
<head>
    <title>Forget Password</title>
    <link rel="stylesheet" type="text/css" href="../css/mycs1.css">
   <!-- <script src="../js/forgetpassjs.js"></script>-->

</head>
<body>

    <form id="forgetPasswordForm" action="" method="POST" enctype="multipart/form-data">
        <div class="exp1">Forget Password</div>
        <table>
            <tr>
                <td><label for="fullname" class="center">User Name</label></td>
                <td><input type="text" id="fullname" class="center" name="fullname" placeholder="Enter your username"><p id ="fnameErrorr" class="error-message"><?php echo $fnameError ;?></td>
            </tr>

            <tr>
                <td><label for="newPassword" class="center">New Password</label></td>
                <td><input type="password" id="newPassword" class="center" name="newPassword" placeholder="Enter new password"><p id ="passErrorr" class="error-message"><?php echo $passwordError ;?></td>
            </tr>

            <tr>
                <td><label for="confirmPassword" class="center">Confirm Password</label></td>
                <td><input type="password" id="confirmPassword" class="center" name="confirmPassword" placeholder="Re-enter new password"><p id ="newpassErrorr" class="error-message"><?php echo $cpasswordError ;?></td>
            </tr>
        </table>

        <input type="submit" name="forgetPassword" id="para1" value="Reset Password">
        <br><br>
        <strong>Back to <a href="../view/patient_login.php">Login</a></strong>
    </form>

</body>
</html>
