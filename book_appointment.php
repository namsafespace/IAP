<?php
require_once "includes/auth.php";
require_patient();
$pid = $_SESSION["patient_id"];
$error = $success = "";

// 30-minute slots, 08:00 - 16:30
$slots = [];
for ($m = 8 * 60; $m <= 16 * 60 + 30; $m += 30) $slots[] = sprintf("%02d:%02d", intdiv($m, 60), $m % 60);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST["appointment_date"] ?? "";
    $time = $_POST["appointment_time"] ?? "";
    $reason = trim($_POST["reason"] ?? "");
    $d = DateTime::createFromFormat("Y-m-d", $date);

    if (!$d || $d->format("Y-m-d") !== $date || $date < date("Y-m-d")) {
        $error = "Please choose a valid date that is today or later.";
    } elseif (!in_array($time, $slots, true)) {
        $error = "Please choose a valid time.";
    } elseif ($reason === "") {
        $error = "Please give a reason for your visit.";
    } else {
        $taken = rows($conn, "SELECT COUNT(*) AS c FROM appointments
                              WHERE appointment_date=? AND appointment_time=? AND status<>'Cancelled'",
                      "ss", $date, $time)[0]["c"];
        $mine = rows($conn, "SELECT COUNT(*) AS c FROM appointments
                             WHERE patient_id=? AND appointment_date=? AND appointment_time=? AND status<>'Cancelled'",
                     "iss", $pid, $date, $time)[0]["c"];
        if ($mine > 0) {
            $error = "You already have an appointment at that time.";
        } elseif ($taken >= 2) {   // max 2 patients per slot
            $error = "That slot is full. Please pick another time.";
        } else {
            $s = $conn->prepare("INSERT INTO appointments (patient_id, appointment_date, appointment_time, reason)
                                 VALUES (?,?,?,?)");
            $s->bind_param("isss", $pid, $date, $time, $reason);
            $s->execute();
            $success = "Appointment booked for $date at $time.";
        }
    }
}

$title = "Book Appointment";
include "includes/header.php";
?>
<h1>Book an Appointment</h1>
<p class="intro">Choose a date and time that suits you.</p>
<?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert ok"><?= e($success) ?> <a href="dashboard.php">View my appointments</a></div><?php endif; ?>

<form method="POST">
  <div class="form-grid">
    <div class="form-group">
      <label for="d">Date</label>
      <input type="date" id="d" name="appointment_date" min="<?= date("Y-m-d") ?>" required>
    </div>
    <div class="form-group">
      <label for="t">Time</label>
      <select id="t" name="appointment_time" required>
        <option value="">Select time</option>
        <?php foreach ($slots as $s): ?><option><?= $s ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group full">
      <label for="r">Reason for visit</label>
      <textarea id="r" name="reason" rows="3" required placeholder="e.g. Fever and headache for 3 days"></textarea>
    </div>
  </div>
  <button type="submit">Book Appointment</button>
</form>
<?php include "includes/footer.php"; ?>