<?php
require_once 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php?page=login");
    exit();
}

$student_id = $_SESSION['user_id'];

// Handle CV Upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['cv'])) {
    if ($_FILES['cv']['error'] == 0) {
        $target_dir = "uploads/";
        // Create uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $file_extension = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
        $safe_filename = "cv_" . $student_id . "." . $file_extension;
        $target_file = $target_dir . $safe_filename;

        // Allow certain file formats
        if (in_array(strtolower($file_extension), ['pdf', 'doc', 'docx'])) {
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $target_file)) {
                // Update database with CV path
                $sql = "UPDATE users SET cv_path = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $target_file, $student_id);
                $stmt->execute();
                $stmt->close();
                $message = "CV uploaded successfully!";
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error = "Sorry, only PDF, DOC, & DOCX files are allowed.";
        }
    }
}
// Handle Details Update
elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];

    $sql = "UPDATE users SET full_name = ?, email = ?, gender = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $full_name, $email, $gender, $student_id);

    if ($stmt->execute()) {
        $message = "Details updated successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$sql = "SELECT full_name, email, username, gender, cv_path FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    session_destroy();
    header("Location: index.php?page=login");
    exit();
}
?>

<h2>My Particulars</h2>
<?php if (isset($message)) echo "<p style='color:green'>$message</p>"; ?>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<h3>Update Your Details</h3>
<form method="post" action="index.php?page=student_particulars">
    <label for="username">Username (Cannot be changed):</label>
    <input type="text" id="username" value="<?php echo htmlspecialchars($student['username']); ?>" disabled>

    <label for="full_name">Full Name:</label>
    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>

    <label for="gender">Gender:</label>
    <select id="gender" name="gender" required>
        <option value="Male" <?php if($student['gender'] == 'Male') echo 'selected'; ?>>Male</option>
        <option value="Female" <?php if($student['gender'] == 'Female') echo 'selected'; ?>>Female</option>
        <option value="Other" <?php if($student['gender'] == 'Other') echo 'selected'; ?>>Other</option>
    </select>

    <button type="submit">Update Details</button>
</form>

<hr>

<h3>Manage Your CV</h3>
<form method="post" action="index.php?page=student_particulars" enctype="multipart/form-data">
    <label for="cv">Upload CV (PDF, DOC, DOCX):</label>
    <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
    <button type="submit">Upload CV</button>
</form>

<?php if (!empty($student['cv_path']) && file_exists($student['cv_path'])): ?>
    <p><strong>Current CV:</strong> <a href="<?php echo htmlspecialchars($student['cv_path']); ?>" target="_blank">View Uploaded CV</a></p>
<?php else: ?>
    <p>You have not uploaded a CV yet.</p>
<?php endif; ?>
