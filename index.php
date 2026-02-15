<?php
ob_start();
session_start();
// Basic routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Automotive Placement Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Automotive Placement Management System</h1>
    </header>
    <nav>
        <a href="index.php?page=home">Home</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="index.php?page=admin_dashboard">Admin Dashboard</a>
                <a href="index.php?page=manage_organizations">Companies</a>
                <a href="index.php?page=upload_internship">Upload Internships</a>
                <a href="index.php?page=placements">Placements</a>
                <a href="index.php?page=accounts_students">Accounts/Students</a>
                <a href="index.php?page=reports">Reports</a>
                <a href="index.php?page=options">Options</a>
            <?php else: ?>
                <a href="index.php?page=student_dashboard">Student Dashboard</a>
                <a href="index.php?page=apply_placement">Apply for Placement</a>
                <a href="index.php?page=my_applications">My Applications</a>
                <a href="index.php?page=notifications">Notifications</a>
                <a href="index.php?page=student_particulars">Student Particulars</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register">Register</a>
        <?php endif; ?>
    </nav>

    <div class="container">
        <?php
        switch ($page) {
            case 'home':
                include 'pages/home.php';
                break;
            case 'login':
                include 'pages/login.php';
                break;
            case 'register':
                include 'pages/register.php';
                break;
            case 'student_dashboard':
                include 'pages/student_dashboard.php';
                break;
            case 'admin_dashboard':
                include 'pages/admin_dashboard.php';
                break;
            case 'apply_placement':
                include 'pages/apply_placement.php';
                break;
            case 'my_applications':
                include 'pages/my_applications.php';
                break;
            case 'manage_organizations':
                include 'pages/manage_organizations.php';
                break;
            case 'upload_internship':
                include 'pages/upload_internship.php';
                break;
            case 'placements':
                include 'pages/placements.php';
                break;
            case 'accounts_students':
                include 'pages/accounts_students.php';
                break;
            case 'notifications':
                include 'pages/notifications.php';
                break;
            case 'student_particulars':
                include 'pages/student_particulars.php';
                break;
            case 'reports':
                include 'pages/reports.php';
                break;
            case 'options':
                include 'pages/options.php';
                break;
            default:
                include 'pages/home.php';
                break;
        }
        ?>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
<?php
ob_end_flush();
?>
