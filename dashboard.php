<?php
require_once "includes/auth.php";
require_patient();
$pid = $_SESSION["patient_id"];
$msg = "";

// Cancel an appointment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cancel_id"])) {
    $s = $conn->prepare("UPDATE appointments SET status='Cancelled'
                         WHERE appointment_id=? AND patient_id=? AND status='Booked'");
    $cid = (int)$_POST["cancel_id"];
    $s->bind_param("ii", $cid, $pid);
    $s->execute();
    $msg = "Appointment cancelled.";
}

$profile = rows($conn, "SELECT * FROM patients WHERE patient_id=?", "i", $pid)[0];
$appts = rows($conn, "SELECT * FROM appointments WHERE patient_id=?
                      ORDER BY appointment_date DESC, appointment_time DESC", "i", $pid);
$triage = rows($conn, "SELECT t.*, s.full_name AS staff_name FROM triage_records t
                       JOIN staff s ON s.staff_id=t.staff_id
                       WHERE t.patient_id=? ORDER BY t.created_at DESC", "i", $pid);
$tests = rows($conn, "SELECT * FROM lab_tests WHERE patient_id=? ORDER BY created_at DESC", "i", $pid);

$title = "My Records";
include "includes/header.php";
?>
<h1>Welcome, <?= e($_SESSION["patient_name"]) ?>!</h1>
<p class="intro">Your appointments, triage visits and test results in one place.</p>
<?php if ($msg): ?><div class="alert ok"><?= e($msg) ?></div><?php endif; ?>

<p><a class="btn-small" href="book_appointment.php">+ Book an appointment</a></p>

<h3>My Details</h3>
<p><?= e($profile["email"]) ?> &middot; <?= e($profile["phone"]) ?> &middot;
   <?= e($profile["gender"]) ?> &middot; DOB <?= e($profile["date_of_birth"]) ?></p>

<h3>My Appointments</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th></th></tr>
<?php foreach ($appts as $a): ?>
<tr>
  <td><?= e($a["appointment_date"]) ?></td>
  <td><?= e(substr($a["appointment_time"], 0, 5)) ?></td>
  <td><?= e($a["reason"]) ?></td>
  <td><span class="badge <?= e($a["status"]) ?>"><?= e($a["status"]) ?></span></td>
  <td><?php if ($a["status"] == "Booked"): ?>
    <form method="POST" class="inline-form" onsubmit="return confirm('Cancel this appointment?');">
      <input type="hidden" name="cancel_id" value="<?= (int)$a["appointment_id"] ?>">
      <button class="btn-small grey">Cancel</button>
    </form><?php endif; ?></td>
</tr>
<?php endforeach; if (!$appts) echo "<tr><td colspan='5'>No appointments yet.</td></tr>"; ?>
</table></div>

<h3>Triage Visits</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Temp °C</th><th>BP</th><th>Pulse</th><th>Resp</th><th>SpO₂</th><th>Weight</th><th>Priority</th><th>Symptoms</th></tr>
<?php foreach ($triage as $t): ?>
<tr>
  <td><?= e(substr($t["created_at"], 0, 16)) ?></td>
  <td><?= e($t["temperature"]) ?></td>
  <td><?= e($t["bp_systolic"]) ?>/<?= e($t["bp_diastolic"]) ?></td>
  <td><?= e($t["pulse"]) ?></td>
  <td><?= e($t["respiratory_rate"]) ?></td>
  <td><?= e($t["oxygen_saturation"]) ?>%</td>
  <td><?= e($t["weight_kg"]) ?> kg</td>
  <td><span class="badge <?= e($t["priority"]) ?>"><?= e($t["priority"]) ?></span></td>
  <td><?= e($t["symptoms"]) ?></td>
</tr>
<?php endforeach; if (!$triage) echo "<tr><td colspan='9'>No triage records yet.</td></tr>"; ?>
</table></div>

<h3>Test Results</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Test</th><th>Result</th><th>Normal range</th><th>Notes</th><th>Status</th></tr>
<?php foreach ($tests as $t): ?>
<tr>
  <td><?= e(substr($t["created_at"], 0, 10)) ?></td>
  <td><?= e($t["test_name"]) ?></td>
  <td><?= $t["result"] !== null ? e($t["result"]) : "Pending" ?></td>
  <td><?= e($t["normal_range"]) ?></td>
  <td><?= e($t["notes"]) ?></td>
  <td><span class="badge"><?= e($t["status"]) ?></span></td>
</tr>
<?php endforeach; if (!$tests) echo "<tr><td colspan='6'>No tests yet.</td></tr>"; ?>
</table></div>
<?php include "includes/footer.php"; ?>