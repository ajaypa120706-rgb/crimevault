<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
$row = $pdo->prepare("SELECT * FROM police_officers WHERE officer_id=?"); $row->execute([$id]); $row = $row->fetch();
$officers = $pdo->query("SELECT officer_id, name, rank FROM police_officers WHERE officer_id != $id")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sup = !empty($_POST['supervisor_id']) ? $_POST['supervisor_id'] : null;
    $stmt = $pdo->prepare("UPDATE police_officers SET name=?, badge_number=?, rank=?, phone=?, email=?, station=?, supervisor_id=? WHERE officer_id=?");
    $stmt->execute([$_POST['name'], $_POST['badge'], $_POST['rank'], $_POST['phone'], $_POST['email'], $_POST['station'], $sup, $id]);
    redirect('police/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Officer</h2>
<div class="card p-4 mt-3">
    <form method="POST">
        <div class="row mb-3"><div class="col"><label>Name</label><input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required></div><div class="col"><label>Badge #</label><input type="text" name="badge" value="<?= $row['badge_number'] ?>" class="form-control" required></div></div>
        <div class="row mb-3"><div class="col"><label>Rank</label><input type="text" name="rank" value="<?= $row['rank'] ?>" class="form-control" required></div><div class="col"><label>Station</label><input type="text" name="station" value="<?= $row['station'] ?>" class="form-control"></div></div>
        <div class="row mb-3"><div class="col"><label>Phone</label><input type="text" name="phone" value="<?= $row['phone'] ?>" class="form-control"></div><div class="col"><label>Email</label><input type="email" name="email" value="<?= $row['email'] ?>" class="form-control"></div></div>
        <div class="mb-3"><label>Supervisor</label><select name="supervisor_id" class="form-select"><option value="">None</option>
            <?php foreach($officers as $o): ?><option value="<?= $o['officer_id'] ?>" <?= $row['supervisor_id']==$o['officer_id']?'selected':'' ?>><?= $o['name'] ?></option><?php endforeach; ?>
        </select></div>
        <button type="submit" class="btn btn-warning">Update</button> <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>