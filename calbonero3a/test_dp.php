<?php
include 'connection.php';

echo "<h2>Database Diagnostic</h2>";

// Test 1: Check connection
if ($conn) {
    echo "✅ Connection successful<br>";
} else {
    echo "❌ Connection failed: " . mysqli_connect_error() . "<br>";
}

// Test 2: Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result && $result->num_rows > 0) {
    echo "✅ Users table exists<br>";
} else {
    echo "❌ Users table does NOT exist<br>";
}

// Test 3: Show all tables in database
$result = $conn->query("SHOW TABLES");
echo "<br>📋 All tables in database:<br>";
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "<br>";
}

// Test 4: Check columns in users table
$result = $conn->query("DESCRIBE users");
if ($result) {
    echo "<br>📋 Columns in users table:<br>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Test 5: Count users by role
$result = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
if ($result) {
    echo "<br>📊 Users by role:<br>";
    while ($row = $result->fetch_assoc()) {
        echo "- " . ($row['role'] ?: 'NULL') . ": " . $row['count'] . " users<br>";
    }
}

$conn->close();
?>