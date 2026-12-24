<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
if(isset($_GET['id'])) $pdo->prepare("DELETE FROM courts WHERE court_id = ?")->execute([$_GET['id']]);
redirect('courts/index.php');
?>