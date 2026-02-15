<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}
?>
<h2>Admin Dashboard</h2>
<p>Welcome, Admin!</p>
<p>Use the navigation menu to manage organizations and view student applications.</p>
