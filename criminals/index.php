<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$query = "SELECT c.*, COUNT(cc.case_id) AS linked_cases,
          GROUP_CONCAT(CONCAT(cc.case_number, ' (', cc.crime_type, ')') SEPARATOR '||') AS case_list
          FROM criminals c
          LEFT JOIN crime_cases cc ON c.criminal_id = cc.criminal_id
          WHERE (c.name LIKE :search OR c.contact LIKE :search)";
$params = [':search' => "%$search%"];

if ($status_filter) {
    $query .= " AND c.status = :status";
    $params[':status'] = $status_filter;
}
$query .= " GROUP BY c.criminal_id ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$criminals = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Criminals</h2>
    <a href="add.php" class="btn btn-primary">Add New Criminal</a>
</div>

<div class="card p-3 mb-4 shadow-sm">
    <form method="GET" class="row g-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search by name or contact..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Active" <?= $status_filter == 'Active' ? 'selected' : '' ?>>Active</option>
                <option value="In Jail" <?= $status_filter == 'In Jail' ? 'selected' : '' ?>>In Jail</option>
                <option value="Released" <?= $status_filter == 'Released' ? 'selected' : '' ?>>Released</option>
                <option value="Wanted" <?= $status_filter == 'Wanted' ? 'selected' : '' ?>>Wanted</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th><th>Photo</th><th>Name</th><th>DOB</th><th>Gender</th><th>Contact</th><th>Status</th><th>Linked Cases</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($criminals as $row): ?>
                <tr>
                    <td><?= $row['criminal_id'] ?></td>
                    <td>
                        <?php if (!empty($row['photo'])): ?>
                            <img src="../assets/uploads/<?= htmlspecialchars($row['photo']) ?>" width="60" height="60" style="object-fit:cover;border-radius:6px;">
                        <?php else: ?>
                            <span class="text-muted">No photo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['date_of_birth'] ?></td>
                    <td><?= $row['gender'] ?></td>
                    <td><?= htmlspecialchars($row['contact']) ?></td>
                    <td><span class="badge bg-<?= $row['status'] == 'In Jail' ? 'danger' : 'secondary' ?>"><?= $row['status'] ?></span></td>
                    <td>
                        <?php if ($row['linked_cases'] > 0): ?>
                            <details>
                                <summary style="cursor:pointer;" title="Click to see all cases"><?= $row['linked_cases'] ?></summary>
                                <ul class="list-unstyled small mb-0 mt-1">
                                    <?php foreach (explode('||', $row['case_list']) as $case): ?>
                                        <li>&bull; <?= htmlspecialchars($case) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        <?php else: ?>
                            0
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['criminal_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $row['criminal_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>