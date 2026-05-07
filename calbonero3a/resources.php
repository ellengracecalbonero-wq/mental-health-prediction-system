<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'connection.php';

// Get user info
$user_id = $_SESSION['user_id'];
$user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mental Health Resources</title>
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
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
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
        .logout-btn:hover {
            background: #7a3b3b;
            color: white;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        .page-header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }
        .resource-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            height: 100%;
        }
        .resource-card:hover {
            transform: translateY(-5px);
        }
        .resource-icon {
            font-size: 50px;
            color: #5a2d2d;
            margin-bottom: 15px;
        }
        .resource-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #5a2d2d;
            margin-bottom: 15px;
        }
        .resource-content {
            color: #555;
            line-height: 1.6;
        }
        .helpline-list {
            list-style: none;
            padding: 0;
        }
        .helpline-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .helpline-list li i {
            color: #5a2d2d;
            margin-right: 10px;
        }
        .btn-resource {
            background-color: #5a2d2d;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            transition: all 0.3s;
        }
        .btn-resource:hover {
            background-color: #7a3b3b;
            color: white;
        }
        .modal-content {
            border-radius: 20px;
        }
        .modal-header {
            background-color: #5a2d2d;
            color: white;
            border-radius: 20px 20px 0 0;
        }
        .article-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.3s;
        }
        .article-item:hover {
            background: #f5f5f5;
        }
        .video-card {
            cursor: pointer;
            transition: transform 0.3s;
        }
        .video-card:hover {
            transform: scale(1.02);
        }
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }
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
        <div class="page-header">
            <h1><i class="fas fa-heartbeat"></i> Mental Health Resources</h1>
            <p>Your well-being is our priority. Here are resources to support you.</p>
        </div>

        <div class="row">
            <!-- Helplines Card -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="resource-title">24/7 Crisis Helplines</div>
                    <div class="resource-content">
                        <ul class="helpline-list">
                            <li><i class="fas fa-phone"></i> <strong>National Mental Health Hotline:</strong> <a href="tel:1553" style="color: #5a2d2d;">1553</a></li>
                            <li><i class="fas fa-phone"></i> <strong>Nat'l Center for Mental Health:</strong> <a href="tel:0289898727" style="color: #5a2d2d;">(02) 8989-8727</a></li>
                            <li><i class="fas fa-phone"></i> <strong>Hopeline PH:</strong> <a href="tel:0288044673" style="color: #5a2d2d;">(02) 8804-4673</a></li>
                            <li><i class="fab fa-viber"></i> <strong>Viber Support:</strong> <a href="https://viber.com" style="color: #5a2d2d;">Hopeline PH Viber</a></li>
                            <li><i class="fab fa-facebook"></i> <strong>Facebook:</strong> <a href="#" style="color: #5a2d2d;">NCMH Crisis Hotline</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Self-Help Articles Card -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="resource-title">Self-Help Articles</div>
                    <div class="resource-content">
                        <p>Read articles to understand and manage your mental health better.</p>
                        <button class="btn-resource" data-bs-toggle="modal" data-bs-target="#articlesModal">
                            <i class="fas fa-book-reader"></i> Read Articles
                        </button>
                    </div>
                </div>
            </div>

            <!-- Video Guides Card -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <div class="resource-title">Video Guides</div>
                    <div class="resource-content">
                        <p>Watch guided meditation and coping strategy videos.</p>
                        <button class="btn-resource" data-bs-toggle="modal" data-bs-target="#videosModal">
                            <i class="fas fa-play-circle"></i> Watch Videos
                        </button>
                    </div>
                </div>
            </div>

            <!-- Coping Strategies Card -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <div class="resource-title">Coping Strategies</div>
                    <div class="resource-content">
                        <p>Learn effective ways to manage stress, anxiety, and depression.</p>
                        <button class="btn-resource" data-bs-toggle="modal" data-bs-target="#copingModal">
                            <i class="fas fa-leaf"></i> Learn Strategies
                        </button>
                    </div>
                </div>
            </div>

            <!-- Support Groups Card -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="resource-title">Support Groups</div>
                    <div class="resource-content">
                        <p>Connect with others who understand what you're going through.</p>
                        <button class="btn-resource" data-bs-toggle="modal" data-bs-target="#supportModal">
                            <i class="fas fa-user-friends"></i> Join Groups
                        </button>
                    </div>
                </div>
            </div>

            <!-- Find a Professional Card -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="resource-card">
                    <div class="resource-icon">
                        <i class="fas fa-hospital-user"></i>
                    </div>
                    <div class="resource-title">Find a Professional</div>
                    <div class="resource-content">
                        <p>Locate mental health professionals and clinics near you.</p>
                        <button class="btn-resource" data-bs-toggle="modal" data-bs-target="#professionalModal">
                            <i class="fas fa-search-location"></i> Search Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Alert -->
        <div class="alert alert-danger text-center mt-4" style="border-radius: 15px;">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Emergency?</strong> If you are in crisis or having thoughts of self-harm, 
            please call the National Mental Health Hotline immediately: <strong><a href="tel:1553" style="color: #721c24;">1553</a></strong>
        </div>
    </div>

    <!-- ==================== MODALS ==================== -->

    <!-- Articles Modal -->
    <div class="modal fade" id="articlesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-book-open"></i> Self-Help Articles</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="article-item" onclick="window.open('https://www.who.int/news-room/fact-sheets/detail/mental-health-strengthening-our-response', '_blank')">
                        <h6><i class="fas fa-file-alt"></i> WHO: Mental Health Facts</h6>
                        <small class="text-muted">World Health Organization - Official guidelines</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.mind.org.uk/information-support/tips-for-everyday-living/', '_blank')">
                        <h6><i class="fas fa-file-alt"></i> Tips for Everyday Living</h6>
                        <small class="text-muted">Practical advice for daily mental wellness</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.psychologytoday.com/us/basics/anxiety', '_blank')">
                        <h6><i class="fas fa-file-alt"></i> Understanding Anxiety</h6>
                        <small class="text-muted">Learn about anxiety symptoms and treatments</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.helpguide.org/articles/depression/coping-with-depression.htm', '_blank')">
                        <h6><i class="fas fa-file-alt"></i> Coping with Depression</h6>
                        <small class="text-muted">Strategies to manage depressive symptoms</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.nami.org/About-Mental-Illness', '_blank')">
                        <h6><i class="fas fa-file-alt"></i> About Mental Illness</h6>
                        <small class="text-muted">NAMI - National Alliance on Mental Illness</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Videos Modal -->
    <div class="modal fade" id="videosModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-video"></i> Video Guides</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="video-card" onclick="window.open('https://www.youtube.com/watch?v=inpok4MKVLM', '_blank')">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-play-circle" style="font-size: 50px; color: #5a2d2d;"></i>
                                        <h6 class="mt-2">5-Minute Meditation</h6>
                                        <small>Guided meditation for beginners</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="video-card" onclick="window.open('https://www.youtube.com/watch?v=ZToicYcHIOU', '_blank')">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-play-circle" style="font-size: 50px; color: #5a2d2d;"></i>
                                        <h6 class="mt-2">Anxiety Relief</h6>
                                        <small>Techniques to calm anxiety fast</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="video-card" onclick="window.open('https://www.youtube.com/watch?v=DrxO6O0X5Uk', '_blank')">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-play-circle" style="font-size: 50px; color: #5a2d2d;"></i>
                                        <h6 class="mt-2">Deep Breathing Exercise</h6>
                                        <small>Reduce stress with breathing techniques</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="video-card" onclick="window.open('https://www.youtube.com/watch?v=2c9o7GjYh6E', '_blank')">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-play-circle" style="font-size: 50px; color: #5a2d2d;"></i>
                                        <h6 class="mt-2">Overcoming Depression</h6>
                                        <small>Stories and strategies</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Coping Strategies Modal -->
    <div class="modal fade" id="copingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-hand-holding-heart"></i> Coping Strategies</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-walking" style="font-size: 30px; color: #5a2d2d;"></i>
                                    <h6 class="mt-2">Physical Activity</h6>
                                    <p class="small">Exercise releases endorphins that improve mood. Aim for 30 minutes daily.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-bed" style="font-size: 30px; color: #5a2d2d;"></i>
                                    <h6 class="mt-2">Sleep Hygiene</h6>
                                    <p class="small">Maintain consistent sleep schedule. Avoid screens before bedtime.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-utensils" style="font-size: 30px; color: #5a2d2d;"></i>
                                    <h6 class="mt-2">Healthy Eating</h6>
                                    <p class="small">Balanced diet supports brain health and emotional stability.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-pen" style="font-size: 30px; color: #5a2d2d;"></i>
                                    <h6 class="mt-2">Journaling</h6>
                                    <p class="small">Write down your thoughts and feelings to process emotions.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-comments" style="font-size: 30px; color: #5a2d2d;"></i>
                                    <h6 class="mt-2">Talk to Someone</h6>
                                    <p class="small">Share your feelings with trusted friends or family.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-spa" style="font-size: 30px; color: #5a2d2d;"></i>
                                    <h6 class="mt-2">Mindfulness</h6>
                                    <p class="small">Practice being present in the moment without judgment.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Groups Modal -->
    <div class="modal fade" id="supportModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-users"></i> Support Groups</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="article-item" onclick="window.open('https://www.facebook.com/groups/mentalhealthPH', '_blank')">
                        <h6><i class="fab fa-facebook"></i> Mental Health PH - Facebook Group</h6>
                        <small>Philippines-based support community</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.reddit.com/r/MentalHealthPH/', '_blank')">
                        <h6><i class="fab fa-reddit"></i> r/MentalHealthPH - Reddit</h6>
                        <small>Anonymous support forum for Filipinos</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.7cups.com/', '_blank')">
                        <h6><i class="fas fa-headset"></i> 7 Cups - Free Listening</h6>
                        <small>Connect with trained listeners anonymously</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Professional Help Modal -->
    <div class="modal fade" id="professionalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-hospital-user"></i> Find a Professional</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="article-item" onclick="window.open('https://nowserving.ph/', '_blank')">
                        <h6><i class="fas fa-mobile-alt"></i> Now Serving PH</h6>
                        <small>Find psychologists and psychiatrists in the Philippines</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.psychologytoday.com/us/therapists/philippines', '_blank')">
                        <h6><i class="fas fa-globe"></i> Psychology Today</h6>
                        <small>Directory of therapists worldwide</small>
                    </div>
                    <div class="article-item" onclick="window.open('https://www.facebook.com/NCMHcrisishotline/', '_blank')">
                        <h6><i class="fab fa-facebook"></i> NCMH Crisis Hotline</h6>
                        <small>Free counseling from National Center for Mental Health</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>