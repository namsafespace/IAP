
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Registration - PatientCare</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h2>PatientCare</h2>
        <a href="login.php">Patient Login</a>
    </header>

    <main class="registration-container">

        <h1>Patient Registration</h1>

        <p class="intro">
            Create your account to access and manage your health records.
        </p>

        <form action="register.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name"
                        name="full_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email"
                        name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone"
                        name="phone" placeholder="Enter phone number" required>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob"
                        name="date_of_birth" required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password"
                        name="password" placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password"
                        name="confirm_password" placeholder="Confirm your password" required>
                </div>

            </div>

            <button type="submit">Create Account</button>

        </form>

        <p class="login-text">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </main>

    <footer>
        <p>&copy; 2026 PatientCare. All rights reserved.</p>
    </footer>

</body>
</html>
