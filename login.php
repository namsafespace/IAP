<?php

require_once "includes/auth.php";   // starts the session, connects to the DB, provides rows()

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // 1. Is this a staff member?
    $staff = rows($conn,
        "SELECT staff_id, full_name, role, password_hash FROM staff WHERE email = ?",
        "s", $email);

    if ($staff && password_verify($password, $staff[0]["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["staff_id"]   = $staff[0]["staff_id"];
        $_SESSION["staff_name"] = $staff[0]["full_name"];
        $_SESSION["staff_role"] = $staff[0]["role"];
        header("Location: staff_dashboard.php");
        exit();
    }

    // 2. Otherwise, is this a patient?
    $patient = rows($conn,
        "SELECT patient_id, full_name, password_hash FROM patients WHERE email = ?",
        "s", $email);

    if ($patient && password_verify($password, $patient[0]["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["patient_id"]   = $patient[0]["patient_id"];
        $_SESSION["patient_name"] = $patient[0]["full_name"];
        header("Location: dashboard.php");
        exit();
    }

    $error = "Incorrect email or password.";
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Login - PatientCare</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h2>PatientCare</h2>
        <a href="index.php">Register</a>
    </header>

    <main class="registration-container">

        <h1>Patient Login</h1>
        <?php if (!empty($error)): ?>
    <p style="color: red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

        <p class="intro">
            Welcome back! Enter your details to access your account.
        </p>

        <form action="login.php" method="POST">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email"
                    name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password"
                    name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit">Login</button>

        </form>

        <p class="login-text">
            Don't have an account?
            <a href="index.php">Register here</a>
        </p>

    </main>

    <footer>
        <p>&copy; 2026 PatientCare. All rights reserved.</p>
    </footer>

</body>
</html>
