<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrimeVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= $base_url ?>/dashboard.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#3b82f6" class="bi bi-shield-check me-2" viewBox="0 0 16 16">
                <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.524C6.157.266 7.31 0 8 0s1.843.265 2.928.524c1.136.271 2.28.665 2.973.893a1.48 1.48 0 0 1 .918 1.138c.63 4.673-.13 8.354-2.18 11.042a11.72 11.72 0 0 1-2.5 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.714 11.714 0 0 1-2.5-2.453C1.928 10.463 1.168 6.783 1.798 2.556a1.48 1.48 0 0 1 .918-1.138c.692-.228 1.836-.622 2.973-.893z"/>
                <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
            </svg>
            CrimeVault
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if(isset($_SESSION['user_id'])): ?>
            <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" href="<?= $base_url ?>/dashboard.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'criminals') !== false ? 'active' : '' ?>" href="<?= $base_url ?>/criminals/index.php">Criminals</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'victims') !== false ? 'active' : '' ?>" href="<?= $base_url ?>/victims/index.php">Victims</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'police') !== false ? 'active' : '' ?>" href="<?= $base_url ?>/police/index.php">Police Officers</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'cases') !== false ? 'active' : '' ?>" href="<?= $base_url ?>/cases/index.php">Crime Cases</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'courts') !== false ? 'active' : '' ?>" href="<?= $base_url ?>/courts/index.php">Courts</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'evidence') !== false ? 'active' : '' ?>" href="<?= $base_url ?>/evidence/index.php">Evidence</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>" href="<?= $base_url ?>/about.php">About</a></li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="btn btn-danger px-4 rounded-1" href="<?= $base_url ?>/logout.php">Logout</a></li>
            </ul>
            <?php else: ?>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/register.php">Register</a></li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container my-5">