<?php

$fnameError = $emailError = $passwordError = $addressError = $genderError = $additionalError = $symptomsError = $specialError = "";
$hasError = false;

// Check form submission
if(isset($_POST['submit'])) {

    // Full Name
    if(empty($_POST['fullName'])){
        $fnameError = "Full Name is required";
        $hasError = true;
    } else {
        $fullName = $_POST['fullName'];
    }

    // Email
    if(empty($_POST['email'])){
        $emailError = "Email is required";
        $hasError = true;
    } elseif(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
        $emailError = "Invalid email format";
        $hasError = true;
    } else {
        $email = $_POST['email'];
    }

    // Password
    if(empty($_POST['password'])){
        $passwordError = "Password is required";
        $hasError = true;
    } else {
        $password = $_POST['password'];
    }

    // Address
    if(empty($_POST['address'])){
        $addressError = "Address is required";
        $hasError = true;
    } else {
        $address = $_POST['address'];
    }

    // Gender
    if(empty($_POST['gender'])){
        $genderError = "Select gender";
        $hasError = true;
    } else {
        $gender = $_POST['gender'];
    }

    // Additional Info
    if(empty($_POST['additionalInfo'])){
        $additionalError = "Provide additional info";
        $hasError = true;
    } else {
        $additionalInfo = $_POST['additionalInfo'];
    }

    // Symptoms
    if(empty($_POST['symptoms'])){
        $symptomsError = "Provide symptoms";
        $hasError = true;
    } else {
        $symptoms = $_POST['symptoms'];
    }

    // Specialization
    if(empty($_POST['specialization'])){
        $specialError = "Select specialization";
        $hasError = true;
    } else {
        $specialization = $_POST['specialization'];
    }

    // Success message
    if(!$hasError){
        $successMessage = "Form submitted successfully!";
    }
}
?>