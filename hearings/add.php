<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$cases = $pdo->query("SELECT case_id, case_number FROM crime_cases")->fetchAll();
$courts = $pdo->query("SELECT court_id, court_name FROM courts")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO court_hearings (case_id, court_id, hearing_date, hearing_time, hearing_type, decision, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$_POST['case_id'], $_POST['court_id'], $_POST['date'], $_POST['time'], $_POST['type'], $_POST['dec'], $_POST['status']]);
    redirect('hearings/index.php');
}
require_once '../includes/header.php';
?>
<h2>Add Hearing</h2><div class="card p-4 mt-3"><form method="POST">
    <div class="row mb-3">
        <div class="col"><label>Case</label><select name="case_id" class="form-select" required><option value="">Select Case</option><?php foreach($cases as $c) echo "<option value='{$c['case_id']}'>{$c['case_number']}</option>"; ?></select></div>
        <div class="col"><label>Court</label><select name="court_id" class="form-select" required><option value="">Select Court</option><?php foreach($courts as $c) echo "<option value='{$c['court_id']}'>{$c['court_name']}</option>"; ?></select></div>
    </div>
    <div class="row mb-3"><div class="col"><label>Date</label><input type="date" name="date" class="form-control" required></div><div class="col"><label>Time</label><input type="time" name="time" class="form-control" required></div><div class="col"><label>Type (e.g. Trial, Bail)</label><input type="text" name="type" class="form-control" required></div></div>
    <div class="mb-3"><label>Decision (If completed)</label><textarea name="dec" class="form-control"></textarea></div>
    <div class="mb-3"><label>Status</label><select name="status" class="form-select"><option>Scheduled</option><option>Completed</option><option>Adjourned</option><option>Cancelled</option></select></div>
    <button type="submit" class="btn btn-success">Save</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
</form></div>
<?php require_once '../includes/footer.php'; ?>