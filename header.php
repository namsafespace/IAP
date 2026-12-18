<?php /* set $title before including */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - PatientCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/additions.css">
</head>
<body>
<header>
    <h2>PatientCare</h2>
    <nav>
    <?php if (isset($_SESSION["patient_id"])): ?>
        <a href="dashboard.php">My Records</a>
        <a href="book_appointment.php">Book Appointment</a>
        <a href="logout.php">Logout</a>
    <?php elseif (isset($_SESSION["staff_id"])): ?>
        <a href="staff_dashboard.php">Staff Dashboard</a>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
    </nav>
</header>
<main class="registration-container wide">