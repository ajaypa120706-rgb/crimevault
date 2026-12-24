<?php
require_once 'config/db.php';
require_once 'includes/header.php';
?>
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h3>About CrimeVault</h3>
    </div>
    <div class="card-body">
        <h4>Crime Record Management System</h4>
        <p>This is a B.Tech CSE DBMS Project designed to manage and track criminal activities, cases, evidence, and court hearings efficiently.</p>
        
        <h5>Objectives</h5>
        <ul>
            <li>Centralize crime data management.</li>
            <li>Link criminals, victims, and officers to respective cases.</li>
            <li>Maintain an evidence chain of custody.</li>
            <li>Track court hearings and case statuses dynamically.</li>
        </ul>

        <h5>Technology Stack</h5>
        <ul>
            <li><strong>Frontend:</strong> HTML5, CSS3, JavaScript, Bootstrap 5</li>
            <li><strong>Backend:</strong> PHP 8+</li>
            <li><strong>Database:</strong> MySQL</li>
            <li><strong>Architecture:</strong> CRUD, PDO Prepared Statements, Session Auth</li>
        </ul>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>