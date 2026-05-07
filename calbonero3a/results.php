<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'connection.php';

$user_id = $_SESSION['user_id'];
$assessments = $conn->query("SELECT * FROM assessments WHERE user_id = $user_id ORDER BY assessment_date DESC");

function getScoreClass($score) {
    if ($score <= 5) return "success";
    if ($score <= 10) return "warning";
    if ($score <= 15) return "danger";
    return "dark";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Assessment Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .container { max-width: 1000px; margin: 40px auto; }
        .score-badge {
            font-size: 24px;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 50px;
        }
        .bg-success { background-color: #28a745 !important; }
        .bg-warning { background-color: #ffc107 !important; color: #333; }
        .bg-danger { background-color: #dc3545 !important; }
        .bg-dark { background-color: #343a40 !important; }
        .modal-header {
            background-color: #5a2d2d !important;
            color: white;
        }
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
        <h2 class="text-center mb-4">My Assessment Results</h2>
        
        <?php if ($assessments && $assessments->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Score</th>
                            <th>Interpretation</th>
                            <th>Recommendation</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $assessments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y h:i A', strtotime($row['assessment_date'])); ?></td>
                            <td>
                                <span class="badge bg-<?php echo getScoreClass($row['total_score']); ?> score-badge">
                                    <?php echo $row['total_score']; ?>/30
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($row['interpretation']); ?></td>
                            <td><?php echo htmlspecialchars($row['recommendation']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick='showDetails(<?php echo json_encode($row); ?>)'>
                                    <i class="fas fa-eye"></i> View Details
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <h4>No assessments yet!</h4>
                <p>Take your first mental health assessment to track your well-being.</p>
                <a href="assessment.php" class="btn btn-primary">Take Assessment</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal for details -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-clipboard-list"></i> Assessment Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showDetails(assessment) {
            // Parse answers if it's a JSON string
            let answersHtml = '';
            if (assessment.answers) {
                let answers = {};
                try {
                    answers = JSON.parse(assessment.answers);
                } catch(e) {
                    answers = {};
                }
                
                const questions = [
                    "Feeling nervous, anxious, or on edge?",
                    "Unable to stop or control worrying?",
                    "Little interest or pleasure in doing things?",
                    "Feeling down, depressed, or hopeless?",
                    "Trouble falling or staying asleep?",
                    "Feeling tired or having little energy?",
                    "Poor appetite or overeating?",
                    "Feeling bad about yourself?",
                    "Trouble concentrating on things?",
                    "Feeling better off dead or hurting yourself?"
                ];
                
                const answerText = {
                    0: "Not at all",
                    1: "Several days",
                    2: "More than half the days",
                    3: "Nearly every day"
                };
                
                for (let i = 1; i <= 10; i++) {
                    let value = answers[i] || 0;
                    answersHtml += `
                        <div class="mb-2 pb-2 border-bottom">
                            <strong>${i}. ${questions[i-1]}</strong><br>
                            <span class="text-muted">Answer: ${answerText[value]}</span>
                        </div>
                    `;
                }
            }
            
            // Determine risk level
            let riskLevel = '';
            let riskColor = '';
            if (assessment.total_score <= 4) {
                riskLevel = 'Minimal Risk';
                riskColor = 'success';
            } else if (assessment.total_score <= 9) {
                riskLevel = 'Mild Risk';
                riskColor = 'warning';
            } else if (assessment.total_score <= 14) {
                riskLevel = 'Moderate Risk';
                riskColor = 'warning';
            } else if (assessment.total_score <= 19) {
                riskLevel = 'Moderately Severe Risk';
                riskColor = 'danger';
            } else {
                riskLevel = 'Severe Risk';
                riskColor = 'danger';
            }
            
            // Build modal content
            const modalBody = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6><i class="fas fa-calendar"></i> Date</h6>
                                <p>${new Date(assessment.assessment_date).toLocaleString()}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6><i class="fas fa-chart-line"></i> Score</h6>
                                <h2 class="text-${riskColor}">${assessment.total_score}/30</h2>
                                <span class="badge bg-${riskColor}">${riskLevel}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-body">
                        <h6><i class="fas fa-info-circle"></i> Interpretation</h6>
                        <p>${assessment.interpretation || 'No interpretation available'}</p>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-body">
                        <h6><i class="fas fa-lightbulb"></i> Recommendation</h6>
                        <p>${assessment.recommendation || 'No recommendation available'}</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h6><i class="fas fa-question-circle"></i> Your Answers</h6>
                        ${answersHtml || '<p class="text-muted">No answer details available</p>'}
                    </div>
                </div>
            `;
            
            document.getElementById('modalBody').innerHTML = modalBody;
            
            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
            modal.show();
        }
    </script>
</body>
</html>