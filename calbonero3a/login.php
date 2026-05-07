<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

include 'connection.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        
        // ✅ Gamitin ang tamang column names (full_name, dili firstname/lastname)
        $sql = "SELECT id, username, password, full_name, email, role, is_active FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        
        // Check if prepare failed
        if ($stmt === false) {
            die("SQL Error: " . $conn->error);
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Check if account is active
            if ($user['is_active'] == 0) {
                $error = "Your account is deactivated. Please contact admin.";
            } elseif (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];  // ✅ full_name ang gamit
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['is_active'] = $user['is_active'];
                
                // Log the login
                $table_check = $conn->query("SHOW TABLES LIKE 'login_logs'");
                if ($table_check && $table_check->num_rows > 0) {
                    $ip = $_SERVER['REMOTE_ADDR'];
                    $log_sql = "INSERT INTO login_logs (user_id, login_time, ip_address) VALUES (?, NOW(), ?)";
                    $log_stmt = $conn->prepare($log_sql);
                    if ($log_stmt) {
                        $log_stmt->bind_param("is", $user['id'], $ip);
                        $log_stmt->execute();
                        $log_stmt->close();
                    }
                }
                
                // Role-based redirection
                if ($_SESSION['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Username not found!";
        }
        $stmt->close();
    } else {
        $error = "Please enter username and password!";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Mental Health Prediction</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 350px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .logo {
            width: 150px;
            margin-bottom: 10px;
        }
        .main-title {
            font-size: 14px;
            letter-spacing: 2px;
            color: #5a2d2d;
            margin-bottom: 20px;
        }
        h2 {
            color: #5a2d2d;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #5a2d2d;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #5a2d2d;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 16px;
        }
        button:hover {
            background-color: #7a3b3b;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .register-link {
            margin-top: 15px;
            display: block;
            color: #5a2d2d;
            text-decoration: none;
        }
        .register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="grace12.png" class="logo" alt="Logo">
        <div class="main-title">MENTAL HEALTH PREDICTION</div>
        <h2>Login</h2>
        
        <?php if (isset($error) && !empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="registration.php" class="register-link">Don't have an account? Register here</a>
    </div>
</body>
</html>