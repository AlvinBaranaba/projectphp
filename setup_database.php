<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "automotive_placement";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to MySQL server.<br>";

// Drop the existing database to ensure a clean setup
$conn->query("DROP DATABASE IF EXISTS $dbname");
echo "Dropped existing database (if any).<br>";

// Read the SQL file
$sqlFile = 'sql/database.sql';
if (!file_exists($sqlFile)) {
    die("Error: SQL file not found at $sqlFile");
}

$sql = file_get_contents($sqlFile);

// Execute the SQL commands
if ($conn->multi_query($sql)) {
    // Clear out any results from the multi_query
    while ($conn->next_result()) {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    }
    
    if ($conn->errno) {
        echo "Error executing SQL: " . $conn->error;
    } else {
        echo "Database setup completed successfully! Tables created.<br>";
        echo "<a href='index.php'>Go to Home Page</a>";
    }
} else {
    echo "Error executing SQL: " . $conn->error;
}

$conn->close();
?>
