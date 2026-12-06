
<?php

session_start();

require_once "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect login information
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Find patient using their email
    $stmt = $conn->prepare(
        "SELECT patient_id, full_name, password_hash
         FROM patients
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $patient = $result->fetch_assoc();

        // Verify the entered password
        if (password_verify($password, $patient["password_hash"])) {

            // Store patient information in session
            $_SESSION["patient_id"] = $patient["patient_id"];
            $_SESSION["patient_name"] = $patient["full_name"];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Incorrect email or password.";
        }

    } else {
        $error = "Incorrect email or password.";
    }

    $stmt->close();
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
