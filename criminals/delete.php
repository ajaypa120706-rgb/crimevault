<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT photo FROM criminals WHERE criminal_id = ?");
    $stmt->execute([$_GET['id']]);
    $photo = $stmt->fetchColumn();

    $stmt = $pdo->prepare("DELETE FROM criminals WHERE criminal_id = ?");
    $stmt->execute([$_GET['id']]);

    if (!empty($photo) && file_exists('../assets/uploads/' . $photo)) {
        unlink('../assets/uploads/' . $photo);
    }
}
redirect('criminals/index.php');
?>