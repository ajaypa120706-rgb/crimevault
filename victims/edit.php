<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
$v = $pdo->prepare("SELECT * FROM victims WHERE victim_id = ?"); $v->execute([$id]); $row = $v->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE victims SET name=?, date_of_birth=?, gender=?, contact=?, address=? WHERE victim_id=?");
    $stmt->execute([$_POST['name'], $_POST['dob'], $_POST['gender'], $_POST['contact'], $_POST['address'], $id]);
    redirect('victims/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Victim</h2>
<div class="card p-4 mt-3">
    <form method="POST">
        <div class="row mb-3"><div class="col"><label>Name</label><input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required></div><div class="col"><label>DOB</label><input type="date" name="dob" value="<?= $row['date_of_birth'] ?>" class="form-control" required></div></div>
        <div class="row mb-3"><div class="col"><label>Gender</label><select name="gender" class="form-select"><option <?= $row['gender']=='Male'?'selected':'' ?>>Male</option><option <?= $row['gender']=='Female'?'selected':'' ?>>Female</option><option <?= $row['gender']=='Other'?'selected':'' ?>>Other</option></select></div><div class="col"><label>Contact</label><input type="text" name="contact" value="<?= $row['contact'] ?>" class="form-control"></div></div>
        <div class="mb-3"><label>Address</label><textarea name="address" class="form-control"><?= $row['address'] ?></textarea></div>
        <button type="submit" class="btn btn-warning">Update</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>