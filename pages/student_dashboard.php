<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php?page=login");
    exit();
}
?>
<h2>Student Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<p>Use the navigation menu to apply for placements or view your application status.</p>
