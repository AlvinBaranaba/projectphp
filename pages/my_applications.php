<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php?page=login");
    exit();
}

$student_id = $_SESSION['user_id'];

// The corrected SQL query
$sql = "SELECT 
            i.title AS internship_title,
            o.name AS company_name,
            a.status,
            a.application_date
        FROM applications a
        JOIN internships i ON a.internship_id = i.id
        JOIN organizations o ON i.organization_id = o.id
        WHERE a.student_id = ?";

$stmt = $conn->prepare($sql);

// Check if prepare() failed
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>My Applications</h2>
<table>
    <thead>
        <tr>
            <th>Internship Title</th>
            <th>Company</th>
            <th>Status</th>
            <th>Date Applied</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['internship_title']); ?></td>
                <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td><?php echo htmlspecialchars($row['application_date']); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php $stmt->close(); ?>
