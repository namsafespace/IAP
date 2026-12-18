<?php
// RUN ONCE in the browser, then DELETE THIS FILE.
require_once "includes/db.php";
$name = "Nurse Joy"; $email = "nurse@patientcare.local"; $pass = "ChangeMe123!"; $role = "nurse";
$hash = password_hash($pass, PASSWORD_DEFAULT);
$s = $conn->prepare("INSERT INTO staff (full_name,email,password_hash,role) VALUES (?,?,?,?)");
$s->bind_param("ssss", $name, $email, $hash, $role);
echo $s->execute() ? "Staff created: $email / $pass. Delete this file now!" : "Error: " . $conn->error;