<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';

// Fetch dynamic counts matching the required layout
$counts = [
    'criminals' => $pdo->query("SELECT COUNT(*) FROM criminals")->fetchColumn(),
    'victims' => $pdo->query("SELECT COUNT(*) FROM victims")->fetchColumn(),
    'police' => $pdo->query("SELECT COUNT(*) FROM police_officers")->fetchColumn(),
    'cases' => $pdo->query("SELECT COUNT(*) FROM crime_cases")->fetchColumn(),
    'pending_cases' => $pdo->query("SELECT COUNT(*) FROM crime_cases WHERE status='Pending'")->fetchColumn(),
    'resolved_cases' => $pdo->query("SELECT COUNT(*) FROM crime_cases WHERE status='Solved'")->fetchColumn()
];
?>
<div class="text-center">
    <h1 class="page-title">Welcome to CrimeVault</h1>
    <p class="page-subtitle">CrimeVault is a crime record management system designed to help police departments and law enforcement agencies <br>efficiently manage crime-related data.</p>
</div>

<div class="row mb-3">
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <h2><?= $counts['criminals'] ?></h2>
            <p>Total Criminals</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <h2><?= $counts['victims'] ?></h2>
            <p>Total Victims</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <h2><?= $counts['police'] ?></h2>
            <p>Police Officers</p>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <h2><?= $counts['cases'] ?></h2>
            <p>Crime Cases</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <h2><?= $counts['pending_cases'] ?></h2>
            <p>Pending Cases</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <h2><?= $counts['resolved_cases'] ?></h2>
            <p>Resolved Cases</p>
        </div>
    </div>
</div>

<div class="row">
    <?php 
    $manage_cards = [
        ['Criminals', 'criminals/index.php'],
        ['Victims', 'victims/index.php'],
        ['Police Officers', 'police/index.php'],
        ['Crime Cases', 'cases/index.php'],
        ['Courts', 'courts/index.php'],
        ['Evidence', 'evidence/index.php']
    ];
    foreach($manage_cards as $c): ?>
    <div class="col-md-6 mb-4">
        <div class="card manage-card">
            <h4><?= $c[0] ?></h4>
            <a href="<?= $base_url ?>/<?= $c[1] ?>" class="btn btn-manage">Manage</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>