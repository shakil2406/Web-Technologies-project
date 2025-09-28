<?php
session_start(); 

if (session_destroy()) {
    header("Location: ../View/patient_login.php");
    exit(); 
}
?>