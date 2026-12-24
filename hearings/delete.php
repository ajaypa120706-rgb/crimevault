<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
if(isset($_GET['id'])) $pdo->prepare("DELETE FROM court_hearings WHERE hearing_id = ?")->execute([$_GET['id']]);
redirect('hearings/index.php');
?>