<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO victims (name, date_of_birth, gender, contact, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['dob'], $_POST['gender'], $_POST['contact'], $_POST['address']]);
    redirect('victims/index.php');
}
require_once '../includes/header.php';
?>
<h2>Add Victim</h2>
<div class="card p-4 mt-3">
    <form method="POST">
        <div class="row mb-3"><div class="col"><label>Name</label><input type="text" name="name" class="form-control" required></div><div class="col"><label>DOB</label><input type="date" name="dob" class="form-control" required></div></div>
        <div class="row mb-3"><div class="col"><label>Gender</label><select name="gender" class="form-select"><option>Male</option><option>Female</option><option>Other</option></select></div><div class="col"><label>Contact</label><input type="text" name="contact" class="form-control"></div></div>
        <div class="mb-3"><label>Address</label><textarea name="address" class="form-control"></textarea></div>
        <button type="submit" class="btn btn-success">Save</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>