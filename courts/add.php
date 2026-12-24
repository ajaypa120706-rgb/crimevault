<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo->prepare("INSERT INTO courts (court_name, location, judge_name, contact) VALUES (?, ?, ?, ?)")->execute([$_POST['name'], $_POST['loc'], $_POST['judge'], $_POST['contact']]);
    redirect('courts/index.php');
}
require_once '../includes/header.php';
?>
<h2>Add Court</h2><div class="card p-4 mt-3"><form method="POST">
    <div class="row mb-3"><div class="col"><label>Court Name</label><input type="text" name="name" class="form-control" required></div><div class="col"><label>Location</label><input type="text" name="loc" class="form-control" required></div></div>
    <div class="row mb-3"><div class="col"><label>Judge Name</label><input type="text" name="judge" class="form-control"></div><div class="col"><label>Contact</label><input type="text" name="contact" class="form-control"></div></div>
    <button type="submit" class="btn btn-success">Save</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
</form></div>
<?php require_once '../includes/footer.php'; ?>