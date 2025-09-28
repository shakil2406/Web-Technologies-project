<?php
// Initialize error variables
$fnameError = $passwordError = $cpasswordError = "";
$hasError = false;

// Check if form is submitted
if(isset($_POST['forgetPassword'])) {

    // Validate User Name
    if(empty($_POST['fullname'])){
        $fnameError = "User Name is required";
        $hasError = true;
    } else {
        $fullname = $_POST['fullname'];
    }

    // Validate New Password
    if(empty($_POST['newPassword'])){
        $passwordError = "New Password is required";
        $hasError = true;
    } elseif(strlen($_POST['newPassword']) < 6){
        $passwordError = "Password must be at least 6 characters";
        $hasError = true;
    } else {
        $newPassword = $_POST['newPassword'];
    }

    // Validate Confirm Password
    if(empty($_POST['confirmPassword'])){
        $cpasswordError = "Confirm Password is required";
        $hasError = true;
    } else {
        $confirmPassword = $_POST['confirmPassword'];
        // Check if passwords match
        if(!isset($passwordError) && $newPassword !== $confirmPassword){
            $cpasswordError = "Passwords do not match";
            $hasError = true;
        }
    }

    // Success message
    if(!$hasError){
        $successMessage = "Password reset successful!";
        // Here you can add code to update the password in database if needed
    }
}
?>
