<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM courts WHERE court_name LIKE :s ORDER BY court_id DESC");
$stmt->execute([':s' => "%$search%"]); $courts = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between mb-4"><h2>Courts</h2><a href="add.php" class="btn btn-primary">Add Court</a></div>
<div class="card p-3 mb-4"><form method="GET" class="row g-3"><div class="col-md-10"><input type="text" name="search" class="form-control" placeholder="Search court..." value="<?= htmlspecialchars($search) ?>"></div><div class="col-md-2"><button type="submit" class="btn btn-secondary w-100">Search</button></div></form></div>
<div class="card shadow-sm table-responsive"><table class="table table-striped mb-0">
    <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Judge</th><th>Contact</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach($courts as $row): ?>
        <tr><td><?= $row['court_id'] ?></td><td><?= $row['court_name'] ?></td><td><?= $row['location'] ?></td><td><?= $row['judge_name'] ?></td><td><?= $row['contact'] ?></td>
        <td><a href="edit.php?id=<?= $row['court_id'] ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete.php?id=<?= $row['court_id'] ?>" class="btn btn-sm btn-danger">Delete</a></td></tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require_once '../includes/footer.php'; ?>