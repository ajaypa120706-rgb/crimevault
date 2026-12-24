<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT h.*, c.case_number, ct.court_name, ct.judge_name 
        FROM court_hearings h 
        JOIN crime_cases c ON h.case_id = c.case_id 
        JOIN courts ct ON h.court_id = ct.court_id 
        WHERE (c.case_number LIKE :s OR ct.court_name LIKE :s)";
$params = [':s' => "%$search%"];
if($status) { $sql .= " AND h.status = :status"; $params[':status'] = $status; }
$sql .= " ORDER BY h.hearing_date DESC";

$stmt = $pdo->prepare($sql); $stmt->execute($params); $hearings = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between mb-4"><h2>Court Hearings</h2><a href="add.php" class="btn btn-primary">Add Hearing</a></div>
<div class="card p-3 mb-4"><form method="GET" class="row g-3">
    <div class="col-md-5"><input type="text" name="search" class="form-control" placeholder="Search case # or court..." value="<?= htmlspecialchars($search) ?>"></div>
    <div class="col-md-5"><select name="status" class="form-select"><option value="">All Statuses</option><option <?= $status=='Scheduled'?'selected':'' ?>>Scheduled</option><option <?= $status=='Completed'?'selected':'' ?>>Completed</option><option <?= $status=='Adjourned'?'selected':'' ?>>Adjourned</option><option <?= $status=='Cancelled'?'selected':'' ?>>Cancelled</option></select></div>
    <div class="col-md-2"><button type="submit" class="btn btn-secondary w-100">Filter</button></div>
</form></div>
<div class="card shadow-sm table-responsive"><table class="table table-striped mb-0">
    <thead><tr><th>ID</th><th>Case #</th><th>Court</th><th>Judge</th><th>Date & Time</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach($hearings as $row): ?>
        <tr><td><?= $row['hearing_id'] ?></td><td><?= $row['case_number'] ?></td><td><?= $row['court_name'] ?></td><td><?= $row['judge_name'] ?></td>
        <td><?= $row['hearing_date'] ?> <?= $row['hearing_time'] ?></td><td><?= $row['hearing_type'] ?></td>
        <td><span class="badge bg-<?= $row['status']=='Completed'?'success':($row['status']=='Scheduled'?'primary':'warning text-dark') ?>"><?= $row['status'] ?></span></td>
        <td><a href="edit.php?id=<?= $row['hearing_id'] ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete.php?id=<?= $row['hearing_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">Delete</a></td></tr>
        <?php endforeach; ?>
    </tbody>
</table></div>
<?php require_once '../includes/footer.php'; ?>