<?php

$fnameError = $opassError = $npassError = $cpassError = "";
$successMessage = "";
$hasError = false;


if (isset($_POST['submit'])) {

  
    if (empty($_POST['fullname'])) {
        $fnameError = "User Name is required";
        $hasError = true;
    } else {
        $fullname = $_POST['fullname'];
    }

   
    if (empty($_POST['oldPassword'])) {
        $opassError = "Old Password is required";
        $hasError = true;
    } else {
        $oldPassword = $_POST['oldPassword'];
    }

    
    if (empty($_POST['newPassword'])) {
        $npassError = "New Password is required";
        $hasError = true;
    } elseif (strlen($_POST['newPassword']) < 6) {
        $npassError = "Password must be at least 6 characters";
        $hasError = true;
    } else {
        $newPassword = $_POST['newPassword'];
    }

    
    if (empty($_POST['confirmPassword'])) {
        $cpassError = "Confirm Password is required";
        $hasError = true;
    } else {
        $confirmPassword = $_POST['confirmPassword'];

        
        if ($newPassword !== $confirmPassword) {
            $cpassError = "Passwords do not match";
            $hasError = true;
        }
    }

    
    if (!$hasError) {
        $successMessage = "Password changed successfully!";
        
    }
}
?>
