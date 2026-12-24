<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $photo = null;
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) && $_FILES['photo']['size'] <= 2 * 1024 * 1024) {
            $photo = uniqid('crim_') . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], '../assets/uploads/' . $photo);
        }
    }

    $sql = "INSERT INTO criminals (name, date_of_birth, gender, contact, address, status, photo) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['dob'], $_POST['gender'], $_POST['contact'], $_POST['address'], $_POST['status'], $photo]);
    redirect('criminals/index.php');
}
require_once '../includes/header.php';
?>
<h2>Add Criminal</h2>
<div class="card shadow-sm p-4 mt-3">
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6">
                <label>Name</label><input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Date of Birth</label><input type="date" name="dob" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label>Gender</label>
                <select name="gender" class="form-select" required>
                    <option>Male</option><option>Female</option><option>Other</option>
                </select>
            </div>
            <div class="col-md-6">
                <label>Contact</label><input type="text" name="contact" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label>Address</label><textarea name="address" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>
        <div class="mb-4">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option>Active</option><option>In Jail</option><option>Released</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Save Criminal</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>