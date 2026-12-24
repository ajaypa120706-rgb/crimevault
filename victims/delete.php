<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
if (isset($_GET['id'])) { $pdo->prepare("DELETE FROM victims WHERE victim_id = ?")->execute([$_GET['id']]); }
redirect('victims/index.php');
?>