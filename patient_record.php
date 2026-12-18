<?php
require_once "includes/auth.php";
require_staff();
$pid = (int)($_GET["patient_id"] ?? 0);
$p = rows($conn, "SELECT * FROM patients WHERE patient_id=?", "i", $pid);
if (!$p) { header("Location: staff_dashboard.php"); exit(); }
$p = $p[0];

// Mark an appointment completed
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["complete_id"])) {
    $s = $conn->prepare("UPDATE appointments SET status='Completed' WHERE appointment_id=? AND patient_id=?");
    $id = (int)$_POST["complete_id"];
    $s->bind_param("ii", $id, $pid);
    $s->execute();
    header("Location: patient_record.php?patient_id=$pid");
    exit();
}

$appts = rows($conn, "SELECT * FROM appointments WHERE patient_id=? ORDER BY appointment_date DESC, appointment_time DESC", "i", $pid);
$triage = rows($conn, "SELECT t.*, s.full_name AS staff_name FROM triage_records t JOIN staff s ON s.staff_id=t.staff_id
                       WHERE t.patient_id=? ORDER BY t.created_at DESC", "i", $pid);
$tests = rows($conn, "SELECT * FROM lab_tests WHERE patient_id=? ORDER BY created_at DESC", "i", $pid);
$age = (new DateTime($p["date_of_birth"]))->diff(new DateTime())->y;

$title = "Patient Record";
include "includes/header.php";
?>
<h1><?= e($p["full_name"]) ?></h1>
<?php if (($_GET["saved"] ?? "") == "triage"): ?><div class="alert ok">Triage record saved.</div><?php endif; ?>
<p class="intro"><?= $age ?> yrs &middot; <?= e($p["gender"]) ?> &middot; <?= e($p["phone"]) ?> &middot; <?= e($p["email"]) ?></p>
<p>
  <a class="btn-small" href="triage.php?patient_id=<?= $pid ?>">+ New triage</a>
  <a class="btn-small" href="tests.php?patient_id=<?= $pid ?>">+ Tests</a>
  <a class="btn-small grey" href="staff_dashboard.php">&larr; Dashboard</a>
</p>

<h3>Appointments</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th></th></tr>
<?php foreach ($appts as $a): ?>
<tr><td><?= e($a["appointment_date"]) ?></td><td><?= e(substr($a["appointment_time"], 0, 5)) ?></td>
  <td><?= e($a["reason"]) ?></td><td><span class="badge <?= e($a["status"]) ?>"><?= e($a["status"]) ?></span></td>
  <td><?php if (in_array($a["status"], ["Booked", "Checked-in"])): ?>
    <form method="POST" class="inline-form"><input type="hidden" name="complete_id" value="<?= (int)$a["appointment_id"] ?>">
    <button class="btn-small">Mark completed</button></form><?php endif; ?></td></tr>
<?php endforeach; if (!$appts) echo "<tr><td colspan='5'>None.</td></tr>"; ?>
</table></div>

<h3>Triage History</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Temp</th><th>BP</th><th>Pulse</th><th>Resp</th><th>SpO₂</th><th>Wt</th><th>Priority</th><th>Symptoms</th><th>By</th></tr>
<?php foreach ($triage as $t): ?>
<tr><td><?= e(substr($t["created_at"], 0, 16)) ?></td><td><?= e($t["temperature"]) ?></td>
  <td><?= e($t["bp_systolic"]) ?>/<?= e($t["bp_diastolic"]) ?></td><td><?= e($t["pulse"]) ?></td>
  <td><?= e($t["respiratory_rate"]) ?></td><td><?= e($t["oxygen_saturation"]) ?>%</td><td><?= e($t["weight_kg"]) ?></td>
  <td><span class="badge <?= e($t["priority"]) ?>"><?= e($t["priority"]) ?></span></td>
  <td><?= e($t["symptoms"]) ?></td><td><?= e($t["staff_name"]) ?></td></tr>
<?php endforeach; if (!$triage) echo "<tr><td colspan='10'>None.</td></tr>"; ?>
</table></div>

<h3>Tests</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Test</th><th>Result</th><th>Range</th><th>Notes</th><th>Status</th></tr>
<?php foreach ($tests as $t): ?>
<tr><td><?= e(substr($t["created_at"], 0, 10)) ?></td><td><?= e($t["test_name"]) ?></td>
  <td><?= $t["result"] !== null ? e($t["result"]) : "Pending" ?></td><td><?= e($t["normal_range"]) ?></td>
  <td><?= e($t["notes"]) ?></td><td><span class="badge"><?= e($t["status"]) ?></span></td></tr>
<?php endforeach; if (!$tests) echo "<tr><td colspan='6'>None.</td></tr>"; ?>
</table></div>
<?php include "includes/footer.php"; ?>