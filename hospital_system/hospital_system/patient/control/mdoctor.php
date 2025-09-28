<?php
// Initialize error variables
$fnameError = $dnameError = $messageError = "";
$successMessage = "";
$hasError = false;

// Check if form is submitted
if (isset($_POST['sendMessage'])) {

    // Validate Patient Name
    if (empty($_POST['patientName'])) {
        $fnameError = "Patient Name is required";
        $hasError = true;
    } else {
        $patientName = trim($_POST['patientName']);
    }

    // Validate Doctor Selection
    if (empty($_POST['doctorName'])) {
        $dnameError = "Please select a doctor";
        $hasError = true;
    } else {
        $doctorName = $_POST['doctorName'];
    }

    // Validate Message
    if (empty($_POST['message'])) {
        $messageError = "Message cannot be empty";
        $hasError = true;
    } else {
        $message = trim($_POST['message']);
    }

    // If no errors, show success or insert into database
    if (!$hasError) {
        $successMessage = "Message sent successfully!";
        // 👉 Here you can add DB insertion logic
    }
}
?>
