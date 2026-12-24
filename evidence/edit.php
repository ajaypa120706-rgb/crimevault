<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
$row = $pdo->prepare("SELECT * FROM evidence WHERE evidence_id=?"); $row->execute([$id]); $ev = $row->fetch();

$cases = $pdo->query("SELECT case_id, case_number FROM crime_cases")->fetchAll();
$officers = $pdo->query("SELECT officer_id, name FROM police_officers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE evidence SET case_id=?, evidence_type=?, description=?, collected_date=?, collected_by=?, location_found=? WHERE evidence_id=?";
    $pdo->prepare($sql)->execute([$_POST['case_id'], $_POST['type'], $_POST['desc'], $_POST['date'], $_POST['officer_id']?:null, $_POST['loc'], $id]);
    redirect('evidence/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Evidence</h2>
<div class="card p-4 mt-3">
    <form method="POST">
        <div class="row mb-3">
            <div class="col"><label>Case</label><select name="case_id" class="form-select" required><?php foreach($cases as $c) echo "<option value='{$c['case_id']}' ".($ev['case_id']==$c['case_id']?'selected':'').">{$c['case_number']}</option>"; ?></select></div>
            <div class="col"><label>Evidence Type</label><input type="text" name="type" value="<?= $ev['evidence_type'] ?>" class="form-control" required></div>
        </div>
        <div class="mb-3"><label>Description</label><textarea name="desc" class="form-control"><?= $ev['description'] ?></textarea></div>
        <div class="row mb-3">
            <div class="col"><label>Date Collected</label><input type="date" name="date" value="<?= $ev['collected_date'] ?>" class="form-control" required></div>
            <div class="col"><label>Collected By</label><select name="officer_id" class="form-select"><option value="">None</option><?php foreach($officers as $o) echo "<option value='{$o['officer_id']}' ".($ev['collected_by']==$o['officer_id']?'selected':'').">{$o['name']}</option>"; ?></select></div>
        </div>
        <div class="mb-3"><label>Location</label><input type="text" name="loc" value="<?= $ev['location_found'] ?>" class="form-control"></div>
        <button type="submit" class="btn btn-warning">Update</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>