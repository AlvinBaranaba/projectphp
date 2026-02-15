<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}

$sql = "SELECT id, username, full_name, email, gender, cv_path, created_at FROM users WHERE role = 'student'";
$result = $conn->query($sql);
?>

<h2>Registered Students</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>CV</th>
            <th>Registered Date</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                <td>
                    <?php if (!empty($row['cv_path']) && file_exists($row['cv_path'])): ?>
                        <a href="<?php echo htmlspecialchars($row['cv_path']); ?>" target="_blank">Download</a>
                    <?php else: ?>
                        Not Uploaded
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
