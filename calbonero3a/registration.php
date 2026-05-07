<?php
include 'connection.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lastname   = $_POST['lastname'] ?? '';
    $firstname  = $_POST['firstname'] ?? '';
    $age        = $_POST['age'] ?? '';
    $gender     = $_POST['gender'] ?? '';
    $birthdate  = $_POST['birthdate'] ?? '';
    $email      = $_POST['email'] ?? '';
    $username   = $_POST['username'] ?? '';
    $password   = $_POST['password'] ?? '';

    if (empty($lastname) || empty($firstname) || empty($email) || empty($username) || empty($password)) {
        $error = "Please fill all required fields.";
    } else {
        // Check if username or email already exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        
        // ✅ Check if prepare failed
        if ($check_stmt === false) {
            die("SQL Error (check): " . $conn->error);
        }
        
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $error = "Username or email already exists!";
        } else {
            // ✅ Combine firstname and lastname into full_name (kay ang table nimo kay full_name ang gamit)
            $full_name = $firstname . ' ' . $lastname;
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // ✅ Default role kay 'teacher' (kay ang enum kay admin, teacher, counselor)
            $default_role = 'teacher';
            $is_active = 1;
            
            $sql = "INSERT INTO users (username, password, full_name, email, role, is_active, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $conn->prepare($sql);
            
            // ✅ Check if prepare failed
            if ($stmt === false) {
                die("SQL Error (insert): " . $conn->error);
            }
            
            $stmt->bind_param("sssssi", $username, $hashedPassword, $full_name, $email, $default_role, $is_active);

            if ($stmt->execute()) {
                $success = "Registration successful! You can now login.";
                echo "<script>
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 2000);
                      </script>";
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mental Health Registration</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #f7f5f2;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .logo {
            width: 180px;
            margin-bottom: 0px;
        }

        .main-title {
            font-size: 15px;
            letter-spacing: 3px;
            color: #5a2d2d;
            margin-bottom: 12px;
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

        .gender {
            text-align: left;
            margin: 10px 0;
            color: #5a2d2d;
        }
        
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }

        select:focus {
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
            font-size: 16px;
        }

        button:hover {
            background-color: #7a3b3b;
        }
        
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .login-link {
            margin-top: 15px;
            display: block;
            color: #5a2d2d;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <img src="grace12.png" class="logo" alt="Logo">
    <div class="main-title">MENTAL HEALTH PREDICTION</div>
    <h2>Registration Form</h2>
    
    <?php if (isset($success) && !empty($success)): ?>
        <div class="message success">
            <?php echo $success; ?>
            <br><br>
            Redirecting to login page...
        </div>
    <?php endif; ?>
    
    <?php if (isset($error) && !empty($error)): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="text" name="lastname" placeholder="Last Name" required>
        <input type="text" name="firstname" placeholder="First Name" required>
        <input type="number" name="age" placeholder="Age" required>

        <div class="gender">
            <strong>Gender:</strong><br>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <input type="date" name="birthdate" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>
    
    <a href="login.php" class="login-link">Already have an account? Login here</a>
</div>

</body>
</html>