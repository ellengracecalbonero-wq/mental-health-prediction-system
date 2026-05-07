<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Info</h1>";

// Check if session exists
echo "<h2>Session Variables:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    echo "✅ User is logged in (ID: " . $_SESSION['user_id'] . ")<br>";
    echo "✅ Role: " . ($_SESSION['role'] ?? 'Not set') . "<br>";
    echo "✅ Username: " . ($_SESSION['username'] ?? 'Not set') . "<br>";
    echo "✅ Full Name: " . ($_SESSION['full_name'] ?? 'Not set') . "<br>";
} else {
    echo "❌ User is NOT logged in<br>";
}

// Check which dashboard should load
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    echo "<br>🔐 This user is an ADMIN. Should go to admin_dashboard.php<br>";
    echo "<a href='admin_dashboard.php'>Click here to go to Admin Dashboard</a>";
} else {
    echo "<br>🔐 This user is a REGULAR USER. Should go to dashboard.php<br>";
    echo "<a href='dashboard.php'>Click here to go to User Dashboard</a>";
}
?>