<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
if(isset($_GET['id'])) $pdo->prepare("DELETE FROM police_officers WHERE officer_id = ?")->execute([$_GET['id']]);
redirect('police/index.php');
?>