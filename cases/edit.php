<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
$row = $pdo->prepare("SELECT * FROM crime_cases WHERE case_id=?"); $row->execute([$id]); $case = $row->fetch();

$criminals = $pdo->query("SELECT criminal_id, name FROM criminals")->fetchAll();
$victims = $pdo->query("SELECT victim_id, name FROM victims")->fetchAll();
$officers = $pdo->query("SELECT officer_id, name FROM police_officers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE crime_cases SET case_number=?, crime_type=?, crime_date=?, location=?, description=?, status=?, criminal_id=?, victim_id=?, officer_id=? WHERE case_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['c_no'], $_POST['type'], $_POST['date'], $_POST['loc'], $_POST['desc'], $_POST['status'], $_POST['c_id']?:null, $_POST['v_id']?:null, $_POST['o_id']?:null, $id]);
    redirect('cases/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Case</h2>
<div class="card p-4 mt-3">
    <form method="POST">
        <div class="row mb-3"><div class="col"><label>Case #</label><input type="text" name="c_no" value="<?= $case['case_number'] ?>" class="form-control" required></div><div class="col"><label>Type</label><input type="text" name="type" value="<?= $case['crime_type'] ?>" class="form-control" required></div><div class="col"><label>Date</label><input type="date" name="date" value="<?= $case['crime_date'] ?>" class="form-control" required></div></div>
        <div class="mb-3"><label>Location</label><input type="text" name="loc" value="<?= $case['location'] ?>" class="form-control" required></div>
        <div class="mb-3"><label>Description</label><textarea name="desc" class="form-control"><?= $case['description'] ?></textarea></div>
        <div class="row mb-3">
            <div class="col"><label>Criminal</label><select name="c_id" class="form-select"><option value="">None</option><?php foreach($criminals as $c) echo "<option value='{$c['criminal_id']}' ".($case['criminal_id']==$c['criminal_id']?'selected':'').">{$c['name']}</option>"; ?></select></div>
            <div class="col"><label>Victim</label><select name="v_id" class="form-select"><option value="">None</option><?php foreach($victims as $v) echo "<option value='{$v['victim_id']}' ".($case['victim_id']==$v['victim_id']?'selected':'').">{$v['name']}</option>"; ?></select></div>
            <div class="col"><label>Officer</label><select name="o_id" class="form-select"><option value="">None</option><?php foreach($officers as $o) echo "<option value='{$o['officer_id']}' ".($case['officer_id']==$o['officer_id']?'selected':'').">{$o['name']}</option>"; ?></select></div>
        </div>
        <div class="mb-3"><label>Status</label><select name="status" class="form-select"><option <?= $case['status']=='Pending'?'selected':'' ?>>Pending</option><option <?= $case['status']=='Under Investigation'?'selected':'' ?>>Under Investigation</option><option <?= $case['status']=='Solved'?'selected':'' ?>>Solved</option><option <?= $case['status']=='Closed'?'selected':'' ?>>Closed</option></select></div>
        <button type="submit" class="btn btn-warning">Update</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>