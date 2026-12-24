<?php
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
function redirect($url) {
    global $base_url;
    header("Location: $base_url/$url");
    exit();
}
?>s