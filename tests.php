<?php
require_once "includes/auth.php";
require_staff();
$pid = (int)($_GET["patient_id"] ?? 0);
$p = rows($conn, "SELECT full_name FROM patients WHERE patient_id=?", "i", $pid);
if (!$p) { header("Location: staff_dashboard.php"); exit(); }
$staff = $_SESSION["staff_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["new_test"])) {                       // order (and optionally record) a test
        $name = trim($_POST["test_name"]);
        $result = trim($_POST["result"]) === "" ? null : trim($_POST["result"]);
        $range = trim($_POST["normal_range"]);
        $notes = trim($_POST["notes"]);
        $status = $result === null ? "Ordered" : "Completed";
        if ($name !== "") {
            $s = $conn->prepare("INSERT INTO lab_tests (patient_id, staff_id, test_name, result, normal_range, notes, status)
                                 VALUES (?,?,?,?,?,?,?)");
            $s->bind_param("iisssss", $pid, $staff, $name, $result, $range, $notes, $status);
            $s->execute();
        }
    } elseif (isset($_POST["update_test"])) {              // enter a result for an ordered test
        $tid = (int)$_POST["test_id"];
        $result = trim($_POST["result"]);
        $notes = trim($_POST["notes"]);
        if ($result !== "") {
            $s = $conn->prepare("UPDATE lab_tests SET result=?, notes=?, status='Completed', staff_id=?
                                 WHERE test_id=? AND patient_id=?");
            $s->bind_param("ssiii", $result, $notes, $staff, $tid, $pid);
            $s->execute();
        }
    }
    header("Location: tests.php?patient_id=$pid");
    exit();
}

$tests = rows($conn, "SELECT * FROM lab_tests WHERE patient_id=? ORDER BY created_at DESC", "i", $pid);
$title = "Tests";
include "includes/header.php";
?>
<h1>Tests: <?= e($p[0]["full_name"]) ?></h1>
<p><a class="btn-small grey" href="patient_record.php?patient_id=<?= $pid ?>">&larr; Back to record</a></p>

<h3>Order / Record a Test</h3>
<form method="POST">
  <input type="hidden" name="new_test" value="1">
  <div class="form-grid">
    <div class="form-group"><label>Test name</label>
      <input name="test_name" list="common" required placeholder="e.g. Malaria RDT">
      <datalist id="common"><option>Malaria RDT</option><option>Full Blood Count</option><option>Blood Glucose</option>
        <option>HIV Test</option><option>Urinalysis</option><option>Pregnancy Test</option><option>Typhoid</option></datalist></div>
    <div class="form-group"><label>Result (leave blank if still pending)</label><input name="result"></div>
    <div class="form-group"><label>Normal range</label><input name="normal_range"></div>
    <div class="form-group"><label>Notes</label><input name="notes"></div>
  </div>
  <button type="submit">Save Test</button>
</form>

<h3>Test History</h3>
<div class="table-wrap"><table>
<tr><th>Date</th><th>Test</th><th>Result</th><th>Range</th><th>Notes</th><th>Status</th></tr>
<?php foreach ($tests as $t): ?>
<tr>
  <td><?= e(substr($t["created_at"], 0, 10)) ?></td>
  <td><?= e($t["test_name"]) ?></td>
  <?php if ($t["status"] == "Ordered"): ?>
    <td colspan="3">
      <form method="POST" class="search-bar" style="margin:0">
        <input type="hidden" name="update_test" value="1">
        <input type="hidden" name="test_id" value="<?= (int)$t["test_id"] ?>">
        <input name="result" placeholder="Result" required>
        <input name="notes" placeholder="Notes">
        <button class="btn-small">Save result</button>
      </form>
    </td>
  <?php else: ?>
    <td><?= e($t["result"]) ?></td><td><?= e($t["normal_range"]) ?></td><td><?= e($t["notes"]) ?></td>
  <?php endif; ?>
  <td><span class="badge"><?= e($t["status"]) ?></span></td>
</tr>
<?php endforeach; if (!$tests) echo "<tr><td colspan='6'>No tests yet.</td></tr>"; ?>
</table></div>
<?php include "includes/footer.php"; ?>