<?php
require_once "includes/auth.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $r = rows($conn, "SELECT staff_id, full_name, role, password_hash FROM staff WHERE email=?",
              "s", trim($_POST["email"]));
    if ($r && password_verify($_POST["password"], $r[0]["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["staff_id"] = $r[0]["staff_id"];
        $_SESSION["staff_name"] = $r[0]["full_name"];
        $_SESSION["staff_role"] = $r[0]["role"];
        header("Location: staff_dashboard.php");
        exit();
    }
    $error = "Incorrect email or password.";
}
$title = "Staff Login";
include "includes/header.php";
?>
<h1>Staff Login</h1>
<p class="intro">For nurses, doctors and lab staff.</p>
<?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
  <div class="form-group"><label for="email">Email</label>
    <input type="email" id="email" name="email" required></div>
  <div class="form-group" style="margin-top:15px"><label for="password">Password</label>
    <input type="password" id="password" name="password" required></div>
  <button type="submit">Login</button>
</form>
<p class="login-text"><a href="login.php">Patient login</a></p>
<?php include "includes/footer.php"; ?>