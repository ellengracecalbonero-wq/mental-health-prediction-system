<?php
include 'connection.php';

if ($conn) {
    echo " Connected successfully to database!";
    echo "<br>Server: " . $conn->host_info;
    echo "<br>Database: mental_health_prediction";
} else {
    echo "❌ Connection failed!";
}
?>