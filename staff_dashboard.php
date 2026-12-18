<?php
require_once "includes/auth.php";
require_staff();
$msg = "";

// Check a patient in
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["checkin_id"])) {
    $s = $conn->prepare("UPDATE appointments SET status='Checked-in' WHERE appointment_id=? AND status='Booked'");
    $id = (int)$_POST["checkin_id"];
    $s->bind_param("i", $id);
    $s->execute();
    $msg = "Patient checked in.";
}

$q = trim($_GET["q"] ?? "");
$like = "%$q%";
$patients = $q !== "" ? rows($conn, "SELECT patient_id, full_name, phone, date_of_birth FROM patients
                                      WHERE full_name LIKE ? OR phone LIKE ? OR email LIKE ? LIMIT 20",
                             "sss", $like, $like, $like) : [];

$appts = rows($conn, "SELECT a.*, p.full_name FROM appointments a JOIN patients p ON p.patient_id=a.patient_id
                      WHERE a.appointment_date >= CURDATE() AND a.status IN ('Booked','Checked-in')
                      ORDER BY a.appointment_date, a.appointment_time");

$title = "Staff Dashboard";
include "includes/header.php";
?>
<h1>Welcome, <?= e($_SESSION["staff_name"]) ?></h1>
<p class="intro">Role: <?= e(ucfirst($_SESSION["staff_role"])) ?></p>
<?php if ($msg): ?><div class="alert ok"><?= e($msg) ?></div><?php endif; ?>

<h3>Find a Patient</h3>
<form class="search-bar" method="GET">
  <input name="q" value="<?= e($q) ?>" placeholder="Name, phone or email">
  <button type="submit">Search</button>
</form>
<?php if ($q !== ""): ?>
<div class="table-wrap"><table>
<tr><th>Name</th><th>Phone</th><th>DOB</th><th></th></tr>
<?php foreach ($patients as $p): ?>
<tr><td><?= e($p["full_name"]) ?></td><td><?= e($p["phone"]) ?></td><td><?= e($p["date_of_birth"]) ?></td>
  <td><a class="btn-small" href="patient_record.php?patient_id=<?= (int)$p["patient_id"] ?>">Open record</a></td></tr>
<?php endforeach; if (!$patients) echo "<tr><td colspan='4'>No match.</td></tr>"; ?>
</table></div>
<?php endif; ?>

<h3>Upcoming Appointments</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Time</th><th>Patient</th><th>Reason</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($appts as $a): ?>
<tr>
  <td><?= e($a["appointment_date"]) ?></td>
  <td><?= e(substr($a["appointment_time"], 0, 5)) ?></td>
  <td><?= e($a["full_name"]) ?></td>
  <td><?= e($a["reason"]) ?></td>
  <td><span class="badge <?= e($a["status"]) ?>"><?= e($a["status"]) ?></span></td>
  <td>
    <?php if ($a["status"] == "Booked"): ?>
    <form method="POST" class="inline-form">
      <input type="hidden" name="checkin_id" value="<?= (int)$a["appointment_id"] ?>">
      <button class="btn-small">Check in</button></form>
    <?php endif; ?>
    <a class="btn-small" href="triage.php?patient_id=<?= (int)$a["patient_id"] ?>&appointment_id=<?= (int)$a["appointment_id"] ?>">Triage</a>
    <a class="btn-small grey" href="patient_record.php?patient_id=<?= (int)$a["patient_id"] ?>">Record</a>
  </td>
</tr>
<?php endforeach; if (!$appts) echo "<tr><td colspan='6'>No upcoming appointments.</td></tr>"; ?>
</table></div>
<?php include "includes/footer.php"; ?>