<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM organizations WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Company deleted successfully.";
    } else {
        $error = "Error deleting company: " . $stmt->error;
    }
    $stmt->close();
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $contact_email = $_POST['contact_email'];

    $sql = "INSERT INTO organizations (name, description, location, contact_email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $description, $location, $contact_email);

    if ($stmt->execute()) {
        $message = "Company added successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$sql = "SELECT * FROM organizations";
$result = $conn->query($sql);
?>

<h2>Organization Management Module</h2>
<?php if (isset($message)) echo "<p style='color:green'>$message</p>"; ?>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<h3>Add New Company</h3>
<form method="post" action="index.php?page=manage_organizations">
    <label for="name">Company Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description"></textarea>

    <label for="location">Location:</label>
    <input type="text" id="location" name="location">

    <label for="contact_email">Contact Email:</label>
    <input type="email" id="contact_email" name="contact_email">

    <button type="submit">Add Company</button>
</form>

<h3>Existing Companies</h3>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Location</th>
            <th>Contact Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td><?php echo htmlspecialchars($row['contact_email']); ?></td>
                <td>
                    <a href="index.php?page=manage_organizations&action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure? This will delete all related internships!');" style="color:red;">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
