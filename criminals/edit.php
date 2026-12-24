<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM criminals WHERE criminal_id = ?");
$stmt->execute([$id]);
$criminal = $stmt->fetch();
if (!$criminal) die("Criminal not found.");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $photo = $criminal['photo'];
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) && $_FILES['photo']['size'] <= 2 * 1024 * 1024) {
            $newPhoto = uniqid('crim_') . '.' . $ext;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], '../assets/uploads/' . $newPhoto)) {
                if (!empty($photo) && file_exists('../assets/uploads/' . $photo)) {
                    unlink('../assets/uploads/' . $photo);
                }
                $photo = $newPhoto;
            }
        }
    }

    $sql = "UPDATE criminals SET name=?, date_of_birth=?, gender=?, contact=?, address=?, status=?, photo=? WHERE criminal_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['dob'], $_POST['gender'], $_POST['contact'], $_POST['address'], $_POST['status'], $photo, $id]);
    redirect('criminals/index.php');
}
require_once '../includes/header.php';
?>
<h2>Edit Criminal</h2>
<div class="card shadow-sm p-4 mt-3">
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6"><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars($criminal['name']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label>Date of Birth</label><input type="date" name="dob" value="<?= $criminal['date_of_birth'] ?>" class="form-control" required></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><label>Gender</label><select name="gender" class="form-select" required>
                <option <?= $criminal['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                <option <?= $criminal['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                <option <?= $criminal['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
            </select></div>
            <div class="col-md-6"><label>Contact</label><input type="text" name="contact" value="<?= htmlspecialchars($criminal['contact']) ?>" class="form-control"></div>
        </div>
        <div class="mb-3"><label>Address</label><textarea name="address" class="form-control"><?= htmlspecialchars($criminal['address']) ?></textarea></div>
        <div class="mb-3">
            <label>Photo</label>
            <?php if (!empty($criminal['photo'])): ?>
                <div class="mb-2"><img src="../assets/uploads/<?= htmlspecialchars($criminal['photo']) ?>" width="100" style="border-radius:6px;"></div>
            <?php endif; ?>
            <input type="file" name="photo" class="form-control" accept="image/*">
            <small class="text-muted">Leave empty to keep the current photo.</small>
        </div>
        <div class="mb-4"><label>Status</label><select name="status" class="form-select" required>
            <option <?= $criminal['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
            <option <?= $criminal['status'] == 'In Jail' ? 'selected' : '' ?>>In Jail</option>
            <option <?= $criminal['status'] == 'Released' ? 'selected' : '' ?>>Released</option>
            <option <?= $criminal['status'] == 'Wanted' ? 'selected' : '' ?>>Wanted</option>
        </select></div>
        <button type="submit" class="btn btn-warning">Update Criminal</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>