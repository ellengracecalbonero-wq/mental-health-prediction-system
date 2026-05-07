<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'connection.php';

$user_id = $_SESSION['user_id'];
$message = '';

// Get user data
$user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->query("UPDATE users SET full_name = '$full_name', email = '$email', password = '$hashed_password' WHERE id = $user_id");
    } else {
        $update = $conn->query("UPDATE users SET full_name = '$full_name', email = '$email' WHERE id = $user_id");
    }
    
    if ($update) {
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
        // Refresh user data
        $user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
        $user = $user_query->fetch_assoc();
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #f7f5f2;
        }
        .header {
            background-color: #5a2d2d;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { width: 60px; }
        .logout-btn {
            background-color: #7a3b3b;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .container { max-width: 600px; margin: 40px auto; }
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-update {
            background-color: #5a2d2d;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-update:hover {
            background-color: #7a3b3b;
        }
        h2 { color: #5a2d2d; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <img src="grace12.png" class="logo" alt="Logo">
            <span style="margin-left: 10px; font-weight: bold;">Mental Health Prediction System</span>
        </div>
        <div>
            Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!
            <a href="dashboard.php" class="logout-btn" style="margin-left: 10px;">← Back</a>
            <a href="logout.php" class="logout-btn" style="margin-left: 10px;">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="profile-card">
            <h2 class="text-center mb-4">👤 My Profile</h2>
            
            <?php echo $message; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    <small class="text-muted">Username cannot be changed</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['role'] ?? 'student'); ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Enter new password">
                </div>
                
                <button type="submit" class="btn-update">Update Profile</button>
            </form>
            
            <hr>
            
            <div class="text-center">
                <small class="text-muted">Account created: <?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>