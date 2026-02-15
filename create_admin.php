<?php
require_once 'db_connect.php';

echo "<h2>Admin Account Creation</h2>";

// --- Admin Credentials ---
$username = 'admin';
$password = 'password123';
$fullName = 'Administrator';
$email = 'admin@example.com';
// -------------------------

// Check if admin already exists
$sql_check = "SELECT id FROM users WHERE username = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $username);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    echo "<p style='color:orange;'>An admin account with the username '<strong>$username</strong>' already exists.</p>";
    echo "<p>You can log in with that account.</p>";
} else {
    // Admin does not exist, create it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'admin';

    $sql_insert = "INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("sssss", $username, $hashed_password, $fullName, $email, $role);

    if ($stmt_insert->execute()) {
        echo "<p style='color:green;'>Admin account created successfully!</p>";
        echo "<p>You can now log in with the following credentials:</p>";
        echo "<ul>";
        echo "<li><strong>Username:</strong> " . $username . "</li>";
        echo "<li><strong>Password:</strong> " . $password . "</li>";
        echo "</ul>";
    } else {
        echo "<p style='color:red;'>Error creating admin account: " . $stmt_insert->error . "</p>";
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();

echo "<hr>";
echo "<p style='font-weight:bold; color:red;'>IMPORTANT: For security, please delete this file (create_admin.php) from your server now.</p>";
echo "<a href='index.php?page=login'>Go to Login Page</a>";
?>
