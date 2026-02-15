<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}

// Fetch report data
$total_students = $conn->query("SELECT COUNT(id) AS count FROM users WHERE role = 'student'")->fetch_assoc()['count'];
$total_companies = $conn->query("SELECT COUNT(id) AS count FROM organizations")->fetch_assoc()['count'];
$total_internships = $conn->query("SELECT COUNT(id) AS count FROM internships")->fetch_assoc()['count'];
$total_applications = $conn->query("SELECT COUNT(id) AS count FROM applications")->fetch_assoc()['count'];
$approved_applications = $conn->query("SELECT COUNT(id) AS count FROM applications WHERE status = 'approved'")->fetch_assoc()['count'];

?>

<h2>Reporting Module</h2>
<p>A summary of system data.</p>

<div class="report-cards">
    <div class="card">
        <h3>Total Students</h3>
        <p><?php echo $total_students; ?></p>
    </div>
    <div class="card">
        <h3>Total Companies</h3>
        <p><?php echo $total_companies; ?></p>
    </div>
    <div class="card">
        <h3>Total Internships</h3>
        <p><?php echo $total_internships; ?></p>
    </div>
    <div class="card">
        <h3>Total Applications</h3>
        <p><?php echo $total_applications; ?></p>
    </div>
    <div class="card">
        <h3>Approved Placements</h3>
        <p><?php echo $approved_applications; ?></p>
    </div>
</div>

<style>
.report-cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.card {
    background: #f9f9f9;
    border: 1px solid #ddd;
    padding: 20px;
    border-radius: 5px;
    text-align: center;
    min-width: 150px;
}
.card h3 {
    margin-top: 0;
}
.card p {
    font-size: 2em;
    margin: 0;
}
</style>
