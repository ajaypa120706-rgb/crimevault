<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
$row = $pdo->prepare("SELECT * FROM court_hearings WHERE hearing_id=?"); $row->execute([$id]); $h = $row->fetch();

$cases = $pdo->query("SELECT case_id, case_number FROM crime_cases")->fetchAll();
$courts = $pdo->query("SELECT court_id, court_name FROM courts")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE court_hearings SET case_id=?, court_id=?, hearing_date=?, hearing_time=?, hearing_type=?, decision=?, status=? WHERE hearing_id=?";
    $pdo->prepare($sql)->execute([$_POST['case_id'], $_POST['court_id'], $_POST['date'], $_POST['time'], $_POST['type'], $_POST['dec'], $_POST['status'], $id]);
    redirect('hearings/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Hearing</h2><div class="card p-4 mt-3"><form method="POST">
    <div class="row mb-3">
        <div class="col"><label>Case</label><select name="case_id" class="form-select" required><?php foreach($cases as $c) echo "<option value='{$c['case_id']}' ".($h['case_id']==$c['case_id']?'selected':'').">{$c['case_number']}</option>"; ?></select></div>
        <div class="col"><label>Court</label><select name="court_id" class="form-select" required><?php foreach($courts as $c) echo "<option value='{$c['court_id']}' ".($h['court_id']==$c['court_id']?'selected':'').">{$c['court_name']}</option>"; ?></select></div>
    </div>
    <div class="row mb-3"><div class="col"><label>Date</label><input type="date" name="date" value="<?= $h['hearing_date'] ?>" class="form-control" required></div><div class="col"><label>Time</label><input type="time" name="time" value="<?= $h['hearing_time'] ?>" class="form-control" required></div><div class="col"><label>Type</label><input type="text" name="type" value="<?= $h['hearing_type'] ?>" class="form-control" required></div></div>
    <div class="mb-3"><label>Decision</label><textarea name="dec" class="form-control"><?= $h['decision'] ?></textarea></div>
    <div class="mb-3"><label>Status</label><select name="status" class="form-select"><option <?= $h['status']=='Scheduled'?'selected':'' ?>>Scheduled</option><option <?= $h['status']=='Completed'?'selected':'' ?>>Completed</option><option <?= $h['status']=='Adjourned'?'selected':'' ?>>Adjourned</option><option <?= $h['status']=='Cancelled'?'selected':'' ?>>Cancelled</option></select></div>
    <button type="submit" class="btn btn-warning">Update</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
</form></div>
<?php require_once '../includes/footer.php'; ?>