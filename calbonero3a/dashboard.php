<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// If admin tries to access user dashboard, redirect to admin dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mental Health Prediction - User Dashboard</title>
    <link rel="icon" type="image/png" href="grace.png">
    <style>
        /* Your existing CSS here - same as before */
        body {
            font-family: 'Georgia', serif;
            background-color: #f7f5f2;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #5a2d2d;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo {
            width: 95px;
            vertical-align: middle;
        }
        .welcome {
            font-size: 16px;
        }
        .logout-btn {
            background-color: #7a3b3b;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-left: 15px;
        }
        .logout-btn:hover {
            background-color: #9a4b4b;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        h2 {
            color: #5a2d2d;
            margin-top: 0;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }
        .feature-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }
        .feature-title {
            font-size: 20px;
            font-weight: bold;
            color: #5a2d2d;
            margin-bottom: 10px;
        }
        .feature-desc {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <img src="grace12.png" class="logo" alt="Logo">
            <span style="margin-left: 10px; font-weight: bold;">Mental Health Prediction System</span>
        </div>
        <div class="welcome">
            <!-- ✅ Changed from firstname/lastname to full_name -->
            Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Welcome to Your Mental Health Journey</h2>
            <p>This system helps you assess your mental health status through a series of questionnaires and provides personalized recommendations to support your well-being.</p>
        </div>
        
        <div class="grid">
            <div class="feature-card" onclick="location.href='assessment.php'">
                <div class="feature-icon">📊</div>
                <div class="feature-title">Mental Health Assessment</div>
                <div class="feature-desc">Take a comprehensive mental health assessment to understand your current state.</div>
            </div>
            
            <div class="feature-card" onclick="location.href='results.php'">
                <div class="feature-icon">📈</div>
                <div class="feature-title">View Results</div>
                <div class="feature-desc">View your previous assessment results and track your progress over time.</div>
            </div>
            
            <div class="feature-card" onclick="location.href='resources.php'">
                <div class="feature-icon">📚</div>
                <div class="feature-title">Resources</div>
                <div class="feature-desc">Access mental health resources, articles, and helpful information.</div>
            </div>
            
            <div class="feature-card" onclick="location.href='profile.php'">
                <div class="feature-icon">👤</div>
                <div class="feature-title">My Profile</div>
                <div class="feature-desc">Update your profile information and account settings.</div>
            </div>
        </div>
    </div>
</body>
</html>