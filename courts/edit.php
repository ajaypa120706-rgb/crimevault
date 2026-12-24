<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM courts WHERE court_id=?"); $stmt->execute([$id]); $c = $stmt->fetch();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo->prepare("UPDATE courts SET court_name=?, location=?, judge_name=?, contact=? WHERE court_id=?")->execute([$_POST['name'], $_POST['loc'], $_POST['judge'], $_POST['contact'], $id]);
    redirect('courts/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Court</h2><div class="card p-4 mt-3"><form method="POST">
    <div class="row mb-3"><div class="col"><label>Court Name</label><input type="text" name="name" value="<?= $c['court_name'] ?>" class="form-control" required></div><div class="col"><label>Location</label><input type="text" name="loc" value="<?= $c['location'] ?>" class="form-control" required></div></div>
    <div class="row mb-3"><div class="col"><label>Judge Name</label><input type="text" name="judge" value="<?= $c['judge_name'] ?>" class="form-control"></div><div class="col"><label>Contact</label><input type="text" name="contact" value="<?= $c['contact'] ?>" class="form-control"></div></div>
    <button type="submit" class="btn btn-warning">Update</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
</form></div>
<?php require_once '../includes/footer.php'; ?>