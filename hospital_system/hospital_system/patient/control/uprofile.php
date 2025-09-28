w<?php
// Initialize error variables
$fnameError = $classError = $addressError = $genderError = $medicalInfoError = "";
$successMessage = "";
$hasError = false;

// Check if form is submitted
if (isset($_POST['updateProfile'])) {

    // Validate Full Name
    if (empty($_POST['fullname'])) {
        $fnameError = "Full Name is required";
        $hasError = true;
    } else {
        $fullname = trim($_POST['fullname']);
    }

    // Validate Email
    if (empty($_POST['email'])) {
        $classError = "Email is required";
        $hasError = true;
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $classError = "Invalid email format";
        $hasError = true;
    } else {
        $email = trim($_POST['email']);
    }

    // Validate Address
    if (empty($_POST['address'])) {
        $addressError = "Address is required";
        $hasError = true;
    } else {
        $address = trim($_POST['address']);
    }

    // Validate Gender
    if (empty($_POST['gender'])) {
        $genderError = "Select a gender";
        $hasError = true;
    } else {
        $gender = $_POST['gender'];
    }

    // Validate Medical Info
    if (empty($_POST['medicalInfo'])) {
        $medicalInfoError = "Medical Information is required";
        $hasError = true;
    } else {
        $medicalInfo = trim($_POST['medicalInfo']);
    }

    // Success message
    if (!$hasError) {
        $successMessage = "Profile updated successfully!";
        // 👉 Here you can add database update logic if needed
    }
}
?>
