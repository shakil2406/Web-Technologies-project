<?php
// Initialize error variables
$fnameError = $specialError = $appointError = $reasonError = "";
$successMessage = "";
$hasError = false;

// Check if form is submitted
if (isset($_POST['bookAppointment'])) {

    // Validate Patient Name
    if (empty($_POST['patientName'])) {
        $fnameError = "Patient Name is required";
        $hasError = true;
    } else {
        $patientName = $_POST['patientName'];
    }

    // Validate Doctor Selection
    if (empty($_POST['doctorName'])) {
        $specialError = "Please select a doctor";
        $hasError = true;
    } else {
        $doctorName = $_POST['doctorName'];
    }

 

    // Validate Appointment Date
    if (empty($_POST['appointmentDate'])) {
        $appointError = "Please select an appointment date";
        $hasError = true;
    } else {
        $appointmentDate = $_POST['appointmentDate'];

        // Optional: Prevent booking for past dates
        if ($appointmentDate < date("Y-m-d")) {
            $appointError = "Appointment date cannot be in the past";
            $hasError = true;
        }
    }

    // Validate Reason
    if (empty($_POST['reason'])) {
        $reasonError = "Reason is required";
        $hasError = true;
    } else {
        $reason = $_POST['reason'];
    }

    // Success message
    if (!$hasError) {
        $successMessage = "Appointment booked successfully!";
        // 👉 Here you can add database insertion logic
    }
}
?>
