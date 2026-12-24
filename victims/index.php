<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$query = "SELECT v.*, COUNT(cc.case_id) as linked_cases 
          FROM victims v LEFT JOIN crime_cases cc ON v.victim_id = cc.victim_id 
          WHERE v.name LIKE :search OR v.contact LIKE :search 
          GROUP BY v.victim_id ORDER BY v.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([':search' => "%$search%"]);
$victims = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Victims</h2>
    <a href="add.php" class="btn btn-primary">Add New Victim</a>
</div>
<div class="card p-3 mb-4"><form method="GET" class="row g-3"><div class="col-md-10"><input type="text" name="search" class="form-control" placeholder="Search victims..." value="<?= htmlspecialchars($search) ?>"></div><div class="col-md-2"><button type="submit" class="btn btn-secondary w-100">Search</button></div></form></div>
<div class="card shadow-sm table-responsive">
    <table class="table table-striped table-hover mb-0">
        <thead><tr><th>ID</th><th>Name</th><th>DOB</th><th>Gender</th><th>Contact</th><th>Linked Cases</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($victims as $row): ?>
            <tr>
                <td><?= $row['victim_id'] ?></td><td><?= htmlspecialchars($row['name']) ?></td><td><?= $row['date_of_birth'] ?></td>
                <td><?= $row['gender'] ?></td><td><?= htmlspecialchars($row['contact']) ?></td><td><?= $row['linked_cases'] ?></td>
                <td><a href="edit.php?id=<?= $row['victim_id'] ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete.php?id=<?= $row['victim_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirm delete?');">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>