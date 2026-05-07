<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'connection.php';

$user_id = $_SESSION['user_id'];

// Get user details
$user_query = $conn->query("SELECT age, gender FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();

$message = '';
$prediction_result = null;

$questions = [
    1 => "How often do you feel nervous, anxious, or on edge?",
    2 => "How often are you unable to stop or control worrying?",
    3 => "How often do you have little interest or pleasure in doing things?",
    4 => "How often do you feel down, depressed, or hopeless?",
    5 => "How often do you have trouble falling asleep or stay asleep?",
    6 => "How often do you feel tired or have little energy?",
    7 => "How often do you have poor appetite or overeating?",
    8 => "How often do you feel bad about yourself?",
    9 => "How often do you have trouble concentrating on things?",
    10 => "How often do you feel that you are better off dead or hurting yourself?"
];

$options = [
    0 => "Not at all",
    1 => "Several days",
    2 => "More than half the days",
    3 => "Nearly every day"
];

// Function to determine condition based on answers
function determineCondition($answers) {
    $total_score = array_sum($answers);
    
    // Depression indicators (questions 3,4,6,8,10)
    $depression_score = $answers[3] + $answers[4] + $answers[6] + $answers[8] + $answers[10];
    
    // Anxiety indicators (questions 1,2,5,7,9)
    $anxiety_score = $answers[1] + $answers[2] + $answers[5] + $answers[7] + $answers[9];
    
    // Stress indicators (questions 1,5,6,9,10)
    $stress_score = $answers[1] + $answers[5] + $answers[6] + $answers[9] + $answers[10];
    
    // Determine primary condition
    $scores = [
        'Depression' => $depression_score,
        'Anxiety' => $anxiety_score,
        'Stress' => $stress_score
    ];
    
    $primary_condition = array_search(max($scores), $scores);
    $primary_score = max($scores);
    
    // Determine severity based on total PHQ-9 score
    if ($total_score <= 4) {
        $severity = "Normal";
        $risk_level = "Low Risk";
        $condition_name = "Normal - No significant concerns";
    } elseif ($total_score <= 9) {
        $severity = "Mild";
        $risk_level = "Mild Risk";
        $condition_name = "Mild " . $primary_condition;
    } elseif ($total_score <= 14) {
        $severity = "Moderate";
        $risk_level = "Moderate Risk";
        $condition_name = "Moderate " . $primary_condition;
    } elseif ($total_score <= 19) {
        $severity = "Moderately Severe";
        $risk_level = "High Risk";
        $condition_name = "Moderately Severe " . $primary_condition;
    } else {
        $severity = "Severe";
        $risk_level = "Critical Risk";
        $condition_name = "Severe " . $primary_condition;
    }
    
    // Generate recommendations
    $recommendations = [
        'Depression' => [
            'Normal' => "Continue your healthy habits! Regular exercise and social connections help maintain mental wellness.",
            'Mild' => "Consider talking to someone you trust. Physical activity and good sleep hygiene can help improve mood.",
            'Moderate' => "Professional counseling is recommended. Cognitive Behavioral Therapy (CBT) has been shown effective for depression.",
            'Moderately Severe' => "Please consult a mental health professional. A combination of therapy and medication may be beneficial.",
            'Severe' => "CRISIS: Please seek immediate professional help. Contact a mental health hotline or go to your nearest hospital."
        ],
        'Anxiety' => [
            'Normal' => "Great job! Practice deep breathing and mindfulness to maintain your mental wellness.",
            'Mild' => "Try relaxation techniques like deep breathing, meditation, or progressive muscle relaxation.",
            'Moderate' => "Consider therapy such as CBT. Anxiety management techniques and lifestyle changes can help significantly.",
            'Moderately Severe' => "Please consult a professional. Medication and therapy together are often effective for anxiety disorders.",
            'Severe' => "CRISIS: Seek immediate help. Panic attacks and severe anxiety require professional intervention."
        ],
        'Stress' => [
            'Normal' => "You're doing well! Continue practicing good stress management techniques.",
            'Mild' => "Try time management, regular breaks, and stress-reduction activities like walking or listening to music.",
            'Moderate' => "Consider stress management counseling. Learning coping strategies can help reduce your stress levels.",
            'Moderately Severe' => "Professional help is recommended. Chronic stress can lead to serious health issues.",
            'Severe' => "CRISIS: Please seek immediate help. Severe stress requires professional intervention."
        ]
    ];
    
    $recommendation = $recommendations[$primary_condition][$severity];
    
    return [
        'condition' => $condition_name,
        'primary_condition' => $primary_condition,
        'severity' => $severity,
        'risk_level' => $risk_level,
        'recommendation' => $recommendation,
        'total_score' => $total_score,
        'depression_score' => $depression_score,
        'anxiety_score' => $anxiety_score,
        'stress_score' => $stress_score
    ];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_assessment'])) {
    $total_score = 0;
    $answers = [];
    
    for ($i = 1; $i <= 10; $i++) {
        $answer = $_POST["q$i"] ?? 0;
        $answers[$i] = intval($answer);
        $total_score += intval($answer);
    }
    
    $answers_json = json_encode($answers);
    
    // Determine condition based on answers
    $result = determineCondition($answers);
    
    // Check if assessments table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'assessments'");
    if ($table_check->num_rows == 0) {
        $create_sql = "CREATE TABLE IF NOT EXISTS assessments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            total_score INT NOT NULL,
            answers TEXT NOT NULL,
            interpretation VARCHAR(100),
            recommendation TEXT,
            risk_level VARCHAR(50),
            condition_name VARCHAR(100),
            depression_score INT,
            anxiety_score INT,
            stress_score INT,
            assessment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        $conn->query($create_sql);
    }
    
    $interpretation = "PHQ-9 Score: $total_score/30 - " . $result['condition'];
    
    $sql = "INSERT INTO assessments (user_id, total_score, answers, interpretation, recommendation, risk_level, condition_name, depression_score, anxiety_score, stress_score) 
            VALUES ($user_id, $total_score, '$answers_json', '$interpretation', '{$result['recommendation']}', '{$result['risk_level']}', '{$result['condition']}', {$result['depression_score']}, {$result['anxiety_score']}, {$result['stress_score']})";
    
    if ($conn->query($sql)) {
        $_SESSION['last_assessment_score'] = $total_score;
        $_SESSION['last_assessment_date'] = date('Y-m-d H:i:s');
        
        // Store prediction result for display
        $prediction_result = $result;
        $message = ""; // Tinanggal ang success message
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mental Health Assessment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Georgia', serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 30px;
        }
        .navbar-brand {
            font-weight: bold;
            color: #5a2d2d !important;
        }
        .navbar-brand img {
            width: 50px;
            margin-right: 10px;
        }
        .logout-btn {
            background: #5a2d2d;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        .question-card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn-submit {
            background-color: #5a2d2d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
        }
        .btn-submit:hover {
            background-color: #7a3b3b;
        }
        h2 {
            color: white;
            text-align: center;
        }
        .result-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .risk-Low { background: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .risk-Mild { background: #fff3cd; color: #856404; border-left: 5px solid #ffc107; }
        .risk-Moderate { background: #fff3cd; color: #856404; border-left: 5px solid #ffc107; }
        .risk-High { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
        .risk-Critical { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
        .scores-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
        }
        .condition-badge {
            font-size: 18px;
            padding: 8px 20px;
            border-radius: 50px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <img src="grace12.png" alt="Logo">
                Mental Health Prediction
            </a>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</span>
                <a href="dashboard.php" class="logout-btn" style="background: #6c757d;">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2><i class="fas fa-clipboard-list"></i> Mental Health Assessment</h2>
        <p class="text-white text-center">Based on PHQ-9 Questionnaire (Last 2 weeks)</p>

        <?php echo $message; ?>
        
        <?php if ($prediction_result): ?>
        <div class="result-card risk-<?php echo $prediction_result['risk_level']; ?>">
            <h3><i class="fas fa-stethoscope"></i> Your Assessment Result</h3>
            <hr>
            
            <div class="row">
                <div class="col-md-6">
                    <p><strong><i class="fas fa-diagnoses"></i> Primary Condition:</strong></p>
                    <h4 class="condition-badge bg-<?php 
                        if($prediction_result['primary_condition'] == 'Depression') echo 'primary';
                        elseif($prediction_result['primary_condition'] == 'Anxiety') echo 'warning';
                        else echo 'info';
                    ?> text-white d-inline-block p-2 rounded">
                        <?php echo $prediction_result['primary_condition']; ?>
                    </h4>
                </div>
                <div class="col-md-6">
                    <p><strong><i class="fas fa-tachometer-alt"></i> Severity:</strong></p>
                    <h4><?php echo $prediction_result['severity']; ?></h4>
                </div>
            </div>
            
            <div class="scores-box">
                <h6><i class="fas fa-chart-pie"></i> Detailed Scores:</h6>
                <div class="row text-center mt-2">
                    <div class="col-4">
                        <span class="badge bg-primary p-2">Depression</span>
                        <h5 class="mt-2"><?php echo $prediction_result['depression_score']; ?>/15</h5>
                    </div>
                    <div class="col-4">
                        <span class="badge bg-warning p-2">Anxiety</span>
                        <h5 class="mt-2"><?php echo $prediction_result['anxiety_score']; ?>/15</h5>
                    </div>
                    <div class="col-4">
                        <span class="badge bg-info p-2">Stress</span>
                        <h5 class="mt-2"><?php echo $prediction_result['stress_score']; ?>/15</h5>
                    </div>
                </div>
            </div>
            
            <p><strong><i class="fas fa-chart-line"></i> PHQ-9 Score:</strong> <?php echo $prediction_result['total_score']; ?>/27</p>
            <p><strong><i class="fas fa-shield-alt"></i> Risk Level:</strong> <span class="badge bg-<?php 
                if($prediction_result['risk_level'] == 'Low Risk') echo 'success';
                elseif($prediction_result['risk_level'] == 'Mild Risk') echo 'warning';
                elseif($prediction_result['risk_level'] == 'Moderate Risk') echo 'warning';
                elseif($prediction_result['risk_level'] == 'High Risk') echo 'danger';
                else echo 'danger';
            ?>"><?php echo $prediction_result['risk_level']; ?></span></p>
            
            <div class="alert alert-info mt-3">
                <strong><i class="fas fa-lightbulb"></i> Recommendation:</strong><br>
                <?php echo $prediction_result['recommendation']; ?>
            </div>
            
            <div class="text-center mt-3">
                <a href="results.php" class="btn btn-primary">
                    <i class="fas fa-chart-bar"></i> View All Results
                </a>
                <a href="assessment.php" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Take Another Assessment
                </a>
            </div>
        </div>
        <?php endif; ?>

        <form method="POST">
            <?php foreach ($questions as $num => $question): ?>
            <div class="question-card">
                <h5><?php echo $num; ?>. <?php echo $question; ?></h5>
                <div class="mt-2">
                    <?php foreach ($options as $value => $label): ?>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="q<?php echo $num; ?>" value="<?php echo $value; ?>" required>
                        <label class="form-check-label"><?php echo $label; ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="text-center mt-4">
                <button type="submit" name="submit_assessment" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Assessment
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>