<?php
require_once "includes/auth.php";
require_staff();
$pid = (int)($_GET["patient_id"] ?? 0);
$aid = (int)($_GET["appointment_id"] ?? 0);
$p = rows($conn, "SELECT full_name FROM patients WHERE patient_id=?", "i", $pid);
if (!$p) { header("Location: staff_dashboard.php"); exit(); }
$error = "";

function num($k) { return ($_POST[$k] ?? "") === "" ? null : $_POST[$k]; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $priority = $_POST["priority"] ?? "Low";
    if (!in_array($priority, ["Low", "Medium", "High", "Emergency"], true)) $priority = "Low";
    $temp = num("temperature"); $sys = num("bp_systolic"); $dia = num("bp_diastolic");
    $pulse = num("pulse"); $resp = num("respiratory_rate"); $spo2 = num("oxygen_saturation");
    $wt = num("weight_kg"); $ht = num("height_cm");
    $symptoms = trim($_POST["symptoms"] ?? "");
    $appt = $aid ?: null;
    $staff = $_SESSION["staff_id"];

    $s = $conn->prepare("INSERT INTO triage_records
      (patient_id, appointment_id, staff_id, temperature, bp_systolic, bp_diastolic, pulse,
       respiratory_rate, oxygen_saturation, weight_kg, height_cm, symptoms, priority)
      VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $s->bind_param("iiidiiiiiddss", $pid, $appt, $staff, $temp, $sys, $dia, $pulse, $resp, $spo2, $wt, $ht, $symptoms, $priority);
    if ($s->execute()) {
        if ($aid) {
            $u = $conn->prepare("UPDATE appointments SET status='Checked-in' WHERE appointment_id=? AND patient_id=? AND status='Booked'");
            $u->bind_param("ii", $aid, $pid);
            $u->execute();
        }
        header("Location: patient_record.php?patient_id=$pid&saved=triage");
        exit();
    }
    $error = "Could not save triage record.";
}

$title = "Triage";
include "includes/header.php";
?>
<h1>Triage: <?= e($p[0]["full_name"]) ?></h1>
<?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
  <div class="form-grid">
    <div class="form-group"><label>Temperature (°C)</label><input type="number" step="0.1" name="temperature" min="30" max="45" required></div>
    <div class="form-group"><label>Pulse (bpm)</label><input type="number" name="pulse" min="20" max="250" required></div>
    <div class="form-group"><label>BP systolic (mmHg)</label><input type="number" name="bp_systolic" min="40" max="300" required></div>
    <div class="form-group"><label>BP diastolic (mmHg)</label><input type="number" name="bp_diastolic" min="20" max="200" required></div>
    <div class="form-group"><label>Respiratory rate (/min)</label><input type="number" name="respiratory_rate" min="4" max="80"></div>
    <div class="form-group"><label>Oxygen saturation (%)</label><input type="number" name="oxygen_saturation" min="50" max="100"></div>
    <div class="form-group"><label>Weight (kg)</label><input type="number" step="0.1" name="weight_kg"></div>
    <div class="form-group"><label>Height (cm)</label><input type="number" step="0.1" name="height_cm"></div>
    <div class="form-group"><label>Priority</label>
      <select name="priority"><option>Low</option><option>Medium</option><option>High</option><option>Emergency</option></select></div>
    <div class="form-group full"><label>Symptoms / notes</label><textarea name="symptoms" rows="3"></textarea></div>
  </div>
  <button type="submit">Save Triage Record</button>
</form>
<?php include "includes/footer.php"; ?>