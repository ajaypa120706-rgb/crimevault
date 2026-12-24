<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
if(isset($_SESSION['user_id'])) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('dashboard.php');
    } else {
        $error = "Invalid email or password.";
    }
}
require_once 'includes/header.php';
?>
<style>
body {
    background: linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)), url("assets/login-bg.jpeg.jpeg") center/cover no-repeat fixed !important;
    min-height: 100vh;
}
</style>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card mt-5 shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4>CrimeVault Login</h4>
            </div>
            <div class="card-body p-4">
                <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="register.php">Don't have an account? Register</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>