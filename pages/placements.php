<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}

// Handle status updates
if (isset($_GET['action']) && isset($_GET['id'])) {
    $application_id = $_GET['id'];
    $new_status = $_GET['action'] == 'approve' ? 'approved' : 'rejected';

    // Update application status
    $update_sql = "UPDATE applications SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_status, $application_id);
    $stmt->execute();
    $stmt->close();

    // Get student_id and internship title for notification
    $info_sql = "SELECT a.student_id, i.title FROM applications a JOIN internships i ON a.internship_id = i.id WHERE a.id = ?";
    $info_stmt = $conn->prepare($info_sql);
    $info_stmt->bind_param("i", $application_id);
    $info_stmt->execute();
    $info_result = $info_stmt->get_result()->fetch_assoc();
    $student_id = $info_result['student_id'];
    $internship_title = $info_result['title'];
    $info_stmt->close();

    // Create a notification for the student
    $message = "Your application for the internship '" . $internship_title . "' has been " . $new_status . ".";
    $notify_sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
    $notify_stmt = $conn->prepare($notify_sql);
    $notify_stmt->bind_param("is", $student_id, $message);
    $notify_stmt->execute();
    $notify_stmt->close();

    header("Location: index.php?page=placements");
    exit();
}

// Fetch all applications
$sql = "SELECT 
            a.id,
            u.full_name AS student_name, 
            o.name AS company_name, 
            i.title AS internship_title,
            a.status,
            a.application_date
        FROM applications a
        JOIN users u ON a.student_id = u.id
        JOIN internships i ON a.internship_id = i.id
        JOIN organizations o ON i.organization_id = o.id
        ORDER BY a.application_date DESC";

$result = $conn->query($sql);
?>

<h2>Application Management</h2>
<p>Review and manage all student applications.</p>

<?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Company</th>
                <th>Internship Title</th>
                <th>Date Applied</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['internship_title']); ?></td>
                    <td><?php echo htmlspecialchars($row['application_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td>
                        <?php if ($row['status'] == 'pending'): ?>
                            <a href="index.php?page=placements&action=approve&id=<?php echo $row['id']; ?>" style="color:green;">Approve</a> |
                            <a href="index.php?page=placements&action=reject&id=<?php echo $row['id']; ?>" style="color:red;">Reject</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No applications found yet.</p>
<?php endif; ?>
