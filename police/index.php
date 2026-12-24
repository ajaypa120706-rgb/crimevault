<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$query = "SELECT p1.*, p2.name as supervisor_name 
          FROM police_officers p1 
          LEFT JOIN police_officers p2 ON p1.supervisor_id = p2.officer_id 
          WHERE p1.name LIKE :s OR p1.badge_number LIKE :s ORDER BY p1.rank";
$stmt = $pdo->prepare($query); $stmt->execute([':s' => "%$search%"]);
$officers = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Police Officers</h2>
    <a href="add.php" class="btn btn-primary">Add Officer</a>
</div>
<div class="card p-3 mb-4"><form method="GET" class="row g-3"><div class="col-md-10"><input type="text" name="search" class="form-control" placeholder="Search by name or badge..." value="<?= htmlspecialchars($search) ?>"></div><div class="col-md-2"><button type="submit" class="btn btn-secondary w-100">Search</button></div></form></div>
<div class="card shadow-sm table-responsive">
    <table class="table table-striped table-hover mb-0">
        <thead><tr><th>Badge</th><th>Name</th><th>Rank</th><th>Station</th><th>Supervisor</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($officers as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['badge_number']) ?></td><td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['rank'] ?></td><td><?= htmlspecialchars($row['station']) ?></td>
                <td><?= $row['supervisor_name'] ?: 'None' ?></td>
                <td><a href="edit.php?id=<?= $row['officer_id'] ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete.php?id=<?= $row['officer_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirm?');">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>