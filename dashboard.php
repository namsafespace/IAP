
<?php

session_start();

// Check whether patient is logged in
if (!isset($_SESSION["patient_id"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h2>PatientCare</h2>
        <a href="logout.php">Logout</a>
        <h2>PatientCare</h2>
    </header>

    <main class="registration-container">

        <h1>Welcome, <?php echo htmlspecialchars($_SESSION["patient_name"]); ?>!</h1>

        <p class="intro">
            Welcome to your patient dashboard.
        </p>

        <h3>Your Health Records</h3>

        <p>You are successfully logged in.</p>

    </main>

</body>
</html>
