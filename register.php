
<?php

require_once "includes/db.php";

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form information
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $date_of_birth = $_POST["date_of_birth"];
    $gender = $_POST["gender"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check that passwords match
    if ($password !== $confirm_password) {
        die("Error: Passwords do not match.");
    }

    // Check email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Please enter a valid email address.");
    }

    // Check whether email already exists
    $check = $conn->prepare(
        "SELECT patient_id FROM patients WHERE email = ?"
    );

    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("Error: This email is already registered.");
    }

    $check->close();

    // Hash the password before storing it
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert patient information into MySQL
    $stmt = $conn->prepare(
        "INSERT INTO patients
        (full_name, email, phone, date_of_birth, gender, password_hash)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssss",
        $full_name,
        $email,
        $phone,
        $date_of_birth,
        $gender,
        $password_hash
    );

    if ($stmt->execute()) {
        echo "<h2>Registration successful!</h2>";
        echo "<p>Your patient account has been created.</p>";
        echo '<a href="index.php">Return to registration page</a>';
    } else {
        echo "Registration failed. Please try again.";
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Please submit the registration form first.";
}

?>
