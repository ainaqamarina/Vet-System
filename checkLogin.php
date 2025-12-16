<?php
session_start();

// Check if the user is logged in by verifying a session variable
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to the login page
    header('Location: login.php');
    exit;
} else {
    // If logged in, redirect to the bookAppointment.php page
    header('Location: bookAppointment.php');
    exit;
}
