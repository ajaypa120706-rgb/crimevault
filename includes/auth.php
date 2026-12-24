<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/crimevault/login.php");
    exit();
}
?>