<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php?page=login");
    exit();
}

// Handle application submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['internship_id'])) {
    $internship_id = $_POST['internship_id'];
    $student_id = $_SESSION['user_id'];

    // Check if already applied
    $check_sql = "SELECT id FROM applications WHERE student_id = ? AND internship_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $student_id, $internship_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "You have already applied for this internship.";
    } else {
        $sql = "INSERT INTO applications (student_id, internship_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $student_id, $internship_id);

        if ($stmt->execute()) {
            $message = "Application submitted successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $check_stmt->close();
}

// Fetch available internships
$internship_sql = "SELECT i.id, i.title, i.description, i.location, o.name AS company_name 
                   FROM internships i
                   JOIN organizations o ON i.organization_id = o.id";
$internship_result = $conn->query($internship_sql);
?>

<h2>Application Submission Module</h2>
<p>Browse available internships and submit your application.</p>

<?php if (isset($message)) echo "<p style='color:green'>$message</p>"; ?>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<h3>Available Internships</h3>
<?php if ($internship_result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $internship_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                    <td>
                        <form method="post" action="index.php?page=apply_placement">
                            <input type="hidden" name="internship_id" value="<?php echo $row['id']; ?>">
                            <button type="submit">Apply</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No internships are available at the moment.</p>
<?php endif; ?>
