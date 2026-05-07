<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// If regular user tries to access admin dashboard, redirect to user dashboard
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'connection.php';

// Get statistics
$stats = [];

// Total students (teachers and counselors)
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role IN ('teacher', 'counselor')");
$stats['total_students'] = $result->fetch_assoc()['total'] ?? 0;

// Total admins
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'admin'");
$stats['total_admins'] = $result->fetch_assoc()['total'] ?? 0;

// Recent logins (last 7 days) - if login_logs table exists
$table_check = $conn->query("SHOW TABLES LIKE 'login_logs'");
if ($table_check && $table_check->num_rows > 0) {
    $result = $conn->query("SELECT COUNT(*) as total FROM login_logs WHERE login_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stats['recent_logins'] = $result->fetch_assoc()['total'] ?? 0;
    
    $result = $conn->query("SELECT COUNT(DISTINCT user_id) as total FROM login_logs WHERE DATE(login_time) = CURDATE()");
    $stats['active_today'] = $result->fetch_assoc()['total'] ?? 0;
} else {
    $stats['recent_logins'] = 0;
    $stats['active_today'] = 0;
}

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");

// Get recent logins
$recent_logins = null;
if ($table_check && $table_check->num_rows > 0) {
    $recent_logins = $conn->query("
        SELECT l.*, u.username, u.full_name 
        FROM login_logs l 
        JOIN users u ON l.user_id = u.id 
        ORDER BY l.login_time DESC 
        LIMIT 10
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Mental Health Prediction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #f4f6f9;
        }
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
        }
        .sidebar-header {
            background: #5a2d2d;
            padding: 20px;
            text-align: center;
        }
        .sidebar-header img {
            width: 80px;
            margin-bottom: 10px;
        }
        .sidebar-header h4 {
            color: white;
            margin: 0;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #5a2d2d;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .content {
            margin-left: 280px;
            padding: 20px;
        }
        .top-navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #5a2d2d;
            margin: 0;
        }
        .logout-btn {
            background-color: #5a2d2d;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #7a3b3b;
            color: white;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .stat-icon {
            font-size: 40px;
            opacity: 0.7;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #5a2d2d;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .btn-primary {
            background-color: #5a2d2d;
            border: none;
        }
        .btn-primary:hover {
            background-color: #7a3b3b;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .nav-link span {
                display: none;
            }
            .content {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="grace12.png" alt="Logo">
            <h4>Mental Health</h4>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="#" data-page="dashboard">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a class="nav-link" href="#" data-page="students">
                <i class="fas fa-users"></i> <span>Students</span>
            </a>
            <a class="nav-link" href="#" data-page="admins">
                <i class="fas fa-user-shield"></i> <span>Administrators</span>
            </a>
            <a class="nav-link" href="#" data-page="logs">
                <i class="fas fa-history"></i> <span>Login Logs</span>
            </a>
            <hr>
            <a class="nav-link text-danger" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="top-navbar">
            <h3 class="page-title">Admin Dashboard</h3>
            <div>
                Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>!
                <a href="logout.php" class="logout-btn ms-3">Logout</a>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div id="dashboardContent">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Total Students</div>
                                <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                            </div>
                            <div class="stat-icon text-primary">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Total Admins</div>
                                <div class="stat-value"><?php echo $stats['total_admins']; ?></div>
                            </div>
                            <div class="stat-icon text-success">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Active Today</div>
                                <div class="stat-value"><?php echo $stats['active_today']; ?></div>
                            </div>
                            <div class="stat-icon text-warning">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Logins (7 days)</div>
                                <div class="stat-value"><?php echo $stats['recent_logins']; ?></div>
                            </div>
                            <div class="stat-icon text-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Logins Table -->
            <div class="table-card">
                <h5><i class="fas fa-history me-2"></i> Recent Login Activity</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Login Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_logins && $recent_logins->num_rows > 0): ?>
                                <?php while ($log = $recent_logins->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($log['username']); ?></td>
                                    <td><?php echo htmlspecialchars($log['full_name']); ?></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($log['login_time'])); ?></td>
                                    <td><?php echo $log['ip_address']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No login records found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Students Content -->
        <div id="studentsContent" style="display: none;">
            <div class="table-card">
                <h5><i class="fas fa-users me-2"></i> All Students</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $students_query = $conn->query("SELECT * FROM users WHERE role IN ('teacher', 'counselor') ORDER BY id DESC");
                            if ($students_query && $students_query->num_rows > 0):
                                while ($user = $students_query->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo $user['role']; ?></td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            32tr
                                <td colspan="5" class="text-center">No students found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Admins Content -->
        <div id="adminsContent" style="display: none;">
            <div class="table-card">
                <h5><i class="fas fa-user-shield me-2"></i> Administrators</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $admins_query = $conn->query("SELECT * FROM users WHERE role = 'admin' ORDER BY id DESC");
                            if ($admins_query && $admins_query->num_rows > 0):
                                while ($admin = $admins_query->fetch_assoc()): 
                            ?>
                            32tr
                                <td><?php echo $admin['id']; ?></td>
                                <td><?php echo htmlspecialchars($admin['username']); ?></td>
                                <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                <td><span class="badge bg-danger">Admin</span></td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No admins found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Logs Content -->
        <div id="logsContent" style="display: none;">
            <div class="table-card">
                <h5><i class="fas fa-history me-2"></i> All Login History</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Login Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($table_check && $table_check->num_rows > 0):
                                $all_logs = $conn->query("
                                    SELECT l.*, u.username, u.full_name 
                                    FROM login_logs l 
                                    JOIN users u ON l.user_id = u.id 
                                    ORDER BY l.login_time DESC 
                                    LIMIT 50
                                ");
                                if ($all_logs && $all_logs->num_rows > 0):
                                    while ($log = $all_logs->fetch_assoc()): 
                            ?>
                            32tr
                                <td><?php echo htmlspecialchars($log['username']); ?></td>
                                <td><?php echo htmlspecialchars($log['full_name']); ?></td>
                                <td><?php echo date('M d, Y h:i A', strtotime($log['login_time'])); ?></td>
                                <td><?php echo $log['ip_address']; ?></td>
                            </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                            32tr
                                <td colspan="4" class="text-center">No login records found</td>
                            </tr>
                            <?php 
                                endif;
                            else:
                            ?>
                            32tr
                                <td colspan="4" class="text-center">Login logs table not found. Please create it.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navigation
        $('.nav-link').click(function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
            
            $('#dashboardContent, #studentsContent, #adminsContent, #logsContent').hide();
            
            if (page === 'dashboard') {
                $('#dashboardContent').show();
                $('.page-title').text('Admin Dashboard');
            } else if (page === 'students') {
                $('#studentsContent').show();
                $('.page-title').text('Manage Students');
            } else if (page === 'admins') {
                $('#adminsContent').show();
                $('.page-title').text('Manage Administrators');
            } else if (page === 'logs') {
                $('#logsContent').show();
                $('.page-title').text('Login History');
            }
        });
    </script>
</body>
</html>