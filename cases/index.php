<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT c.*, cr.name as criminal_name, v.name as victim_name, p.name as officer_name 
        FROM crime_cases c 
        LEFT JOIN criminals cr ON c.criminal_id = cr.criminal_id 
        LEFT JOIN victims v ON c.victim_id = v.victim_id 
        LEFT JOIN police_officers p ON c.officer_id = p.officer_id 
        WHERE (c.case_number LIKE :s OR c.crime_type LIKE :s)";
$params = [':s' => "%$search%"];
if($status) { $sql .= " AND c.status = :status"; $params[':status'] = $status; }
$sql .= " ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql); $stmt->execute($params); $cases = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between mb-4"><h2>Crime Cases</h2><a href="add.php" class="btn btn-primary">Add Case</a></div>
<div class="card p-3 mb-4"><form method="GET" class="row g-3">
    <div class="col-md-5"><input type="text" name="search" class="form-control" placeholder="Search case # or type..." value="<?= htmlspecialchars($search) ?>"></div>
    <div class="col-md-5"><select name="status" class="form-select"><option value="">All Statuses</option><option <?= $status=='Pending'?'selected':'' ?>>Pending</option><option <?= $status=='Under Investigation'?'selected':'' ?>>Under Investigation</option><option <?= $status=='Solved'?'selected':'' ?>>Solved</option><option <?= $status=='Closed'?'selected':'' ?>>Closed</option></select></div>
    <div class="col-md-2"><button type="submit" class="btn btn-secondary w-100">Filter</button></div>
</form></div>
<div class="card shadow-sm table-responsive">
    <table class="table table-striped mb-0">
        <thead><tr><th>Case #</th><th>Type</th><th>Date</th><th>Criminal</th><th>Victim</th><th>Officer</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($cases as $row): ?>
            <tr>
                <td><?= $row['case_number'] ?></td><td><?= $row['crime_type'] ?></td><td><?= $row['crime_date'] ?></td>
                <td><?= $row['criminal_name'] ?: '-' ?></td><td><?= $row['victim_name'] ?: '-' ?></td><td><?= $row['officer_name'] ?: '-' ?></td>
                <td><span class="badge bg-<?= $row['status']=='Solved'?'success':($row['status']=='Pending'?'warning text-dark':'primary') ?>"><?= $row['status'] ?></span></td>
                <td><a href="edit.php?id=<?= $row['case_id'] ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete.php?id=<?= $row['case_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete case?');">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>