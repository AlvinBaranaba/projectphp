<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $organization_id = $_POST['organization_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];

    $sql = "INSERT INTO internships (organization_id, title, description, location) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $organization_id, $title, $description, $location);

    if ($stmt->execute()) {
        $message = "Internship uploaded successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$org_sql = "SELECT id, name FROM organizations";
$org_result = $conn->query($org_sql);
?>

<h2>Upload Internship</h2>
<?php if (isset($message)) echo "<p style='color:green'>$message</p>"; ?>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post" action="index.php?page=upload_internship">
    <label for="organization_id">Organization:</label>
    <select id="organization_id" name="organization_id" required>
        <?php while($row = $org_result->fetch_assoc()): ?>
            <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
        <?php endwhile; ?>
    </select>

    <label for="title">Internship Title:</label>
    <input type="text" id="title" name="title" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required></textarea>

    <label for="location">Location:</label>
    <input type="text" id="location" name="location">

    <button type="submit">Upload</button>
</form>
