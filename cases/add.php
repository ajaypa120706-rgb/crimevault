<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$criminals = $pdo->query("SELECT criminal_id, name FROM criminals")->fetchAll();
$victims = $pdo->query("SELECT victim_id, name FROM victims")->fetchAll();
$officers = $pdo->query("SELECT officer_id, name FROM police_officers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO crime_cases (case_number, crime_type, crime_date, location, description, status, criminal_id, victim_id, officer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['c_no'], $_POST['type'], $_POST['date'], $_POST['loc'], $_POST['desc'], $_POST['status'], $_POST['c_id']?:null, $_POST['v_id']?:null, $_POST['o_id']?:null]);
    redirect('cases/index.php');
}
require_once '../includes/header.php';
?>
<h2>Add Case</h2>
<div class="card p-4 mt-3">
    <form method="POST">
        <div class="row mb-3"><div class="col"><label>Case Number</label><input type="text" name="c_no" class="form-control" required></div><div class="col"><label>Crime Type</label><input type="text" name="type" class="form-control" required></div><div class="col"><label>Date</label><input type="date" name="date" class="form-control" required></div></div>
        <div class="mb-3"><label>Location</label><input type="text" name="loc" class="form-control" required></div>
        <div class="mb-3"><label>Description</label><textarea name="desc" class="form-control"></textarea></div>
        <div class="row mb-3">
            <div class="col"><label>Criminal</label><select name="c_id" class="form-select"><option value="">Unknown/None</option><?php foreach($criminals as $c) echo "<option value='{$c['criminal_id']}'>{$c['name']}</option>"; ?></select></div>
            <div class="col"><label>Victim</label><select name="v_id" class="form-select"><option value="">Unknown/None</option><?php foreach($victims as $v) echo "<option value='{$v['victim_id']}'>{$v['name']}</option>"; ?></select></div>
            <div class="col"><label>Assigned Officer</label><select name="o_id" class="form-select"><option value="">None</option><?php foreach($officers as $o) echo "<option value='{$o['officer_id']}'>{$o['name']}</option>"; ?></select></div>
        </div>
        <div class="mb-3"><label>Status</label><select name="status" class="form-select"><option>Pending</option><option>Under Investigation</option><option>Solved</option><option>Closed</option></select></div>
        <button type="submit" class="btn btn-success">Save Case</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>