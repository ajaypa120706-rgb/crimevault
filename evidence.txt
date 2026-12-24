<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$sql = "SELECT e.*, c.case_number, p.name as officer_name 
        FROM evidence e 
        LEFT JOIN crime_cases c ON e.case_id = c.case_id 
        LEFT JOIN police_officers p ON e.collected_by = p.officer_id 
        WHERE e.evidence_type LIKE :s OR c.case_number LIKE :s ORDER BY e.collected_date DESC";
$stmt = $pdo->prepare($sql); $stmt->execute([':s' => "%$search%"]); $evidence = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between mb-4"><h2>Evidence Logs</h2><a href="add.php" class="btn btn-primary">Add Evidence</a></div>
<div class="card p-3 mb-4"><form method="GET" class="row g-3"><div class="col-md-10"><input type="text" name="search" class="form-control" placeholder="Search by type or case #..." value="<?= htmlspecialchars($search) ?>"></div><div class="col-md-2"><button type="submit" class="btn btn-secondary w-100">Search</button></div></form></div>
<div class="card shadow-sm table-responsive">
    <table class="table table-striped mb-0">
        <thead><tr><th>ID</th><th>Case #</th><th>Type</th><th>Description</th><th>Collected Date</th><th>Officer</th><th>Location</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($evidence as $row): ?>
            <tr>
                <td><?= $row['evidence_id'] ?></td><td><?= $row['case_number'] ?></td><td><?= $row['evidence_type'] ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td><td><?= $row['collected_date'] ?></td>
                <td><?= $row['officer_name'] ?: '-' ?></td><td><?= htmlspecialchars($row['location_found']) ?></td>
                <td><a href="edit.php?id=<?= $row['evidence_id'] ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete.php?id=<?= $row['evidence_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>