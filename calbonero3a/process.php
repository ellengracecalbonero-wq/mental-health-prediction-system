<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
    $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
    $age = isset($_POST['age']) ? trim($_POST['age']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $birthdate = isset($_POST['birthdate']) ? trim($_POST['birthdate']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    $errors = array();
    
    if (empty($lastname)) {
        $errors[] = "Last name is required";
    }
    if (empty($firstname)) {
        $errors[] = "First name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    }
    if (empty($username)) {
        $errors[] = "Username is required";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (!empty($errors)) {
        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head><title>Registration Error</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .error-container { background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; display: inline-block; }
                ul { text-align: left; }
                a { color: #5a2d2d; text-decoration: none; }
                a:hover { text-decoration: underline; }
              </style>";
        echo "</head>";
        echo "<body>";
        echo "<div class='error-container'>";
        echo "<h3>Please fix the following errors:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='registration.php'>← Go back to registration</a>";
        echo "</div>";
        echo "</body>";
        echo "</html>";
        exit();
    }
    
    $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head><title>Registration Error</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .error-container { background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; display: inline-block; }
                a { color: #5a2d2d; text-decoration: none; }
                a:hover { text-decoration: underline; }
              </style>";
        echo "</head>";
        echo "<body>";
        echo "<div class='error-container'>";
        echo "<h3>Username or email already exists!</h3>";
        echo "<br><a href='registration.php'>← Try again</a>";
        echo "</div>";
        echo "</body>";
        echo "</html>";
        $check_stmt->close();
        $conn->close();
        exit();
    }
    $check_stmt->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
   
    $sql = "INSERT INTO users (lastname, firstname, age, gender, birthdate, email, username, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("ssisssss", $lastname, $firstname, $age, $gender, $birthdate, $email, $username, $hashedPassword);
    
    if ($stmt->execute()) {
        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head><title>Registration Successful</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .success-container { background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; display: inline-block; }
                a { color: #5a2d2d; text-decoration: none; }
                a:hover { text-decoration: underline; }
                .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background-color: #5a2d2d; color: white; border-radius: 5px; }
                .btn:hover { background-color: #7a3b3b; text-decoration: none; }
              </style>";
        echo "</head>";
        echo "<body>";
        echo "<div class='success-container'>";
        echo "<h2>✓ Registration Successful!</h2>";
        echo "<p>Welcome, <strong>" . htmlspecialchars($firstname) . " " . htmlspecialchars($lastname) . "</strong>!</p>";
        echo "<p>Your account has been created successfully.</p>";
        echo "<a href='registration.php' class='btn'>Register Another Account</a>";
        echo "</div>";
        echo "</body>";
        echo "</html>";
    } else {
        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head><title>Registration Error</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                .error-container { background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; display: inline-block; }
                a { color: #5a2d2d; text-decoration: none; }
              </style>";
        echo "</head>";
        echo "<body>";
        echo "<div class='error-container'>";
        echo "<h3>Error: " . $stmt->error . "</h3>";
        echo "<br><a href='registration.php'>← Go back</a>";
        echo "</div>";
        echo "</body>";
        echo "</html>";
    }

    $stmt->close();
    $conn->close();
    
} else {

    header("Location: registration.php");
    exit();
}
?>