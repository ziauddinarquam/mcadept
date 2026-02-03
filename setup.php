<?php
// setup.php - run once to create database and tables
$host = 'localhost';
$user = 'root';
$pass = '';
$sql_file = __DIR__ . '/sql/database.sql';

if (!file_exists($sql_file)) {
    die("❌ SQL file not found: $sql_file");
}

// Read the SQL file
$sql_content = file_get_contents($sql_file);
if ($sql_content === false) {
    die("❌ Could not read SQL file.");
}

// Connect to MySQL server (no DB selected yet)
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Split SQL file into statements
$statements = array_filter(array_map('trim', explode(";", $sql_content)));

echo "⚙️ Running database setup...\n";

foreach ($statements as $stmt) {
    if ($stmt !== '') {
        if (!$conn->query($stmt)) {
            echo "⚠️ Error executing query:\n" . $stmt . "\n";
            echo "Error: " . $conn->error . "\n\n";
        }
    }
}

$conn->close();
echo "✅ Database and tables created successfully (or already exist).\n";
echo "➡️ Sample logins:\n";
echo "   Admin: admin / admin123\n";
echo "   Teacher: teacher1 / teacher123\n";
echo "   Student: zia / student123\n";
?>
