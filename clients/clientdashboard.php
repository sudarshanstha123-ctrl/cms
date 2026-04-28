<?php
session_start();
if(!isset($_SESSION['clientid'])) {
  header("Location: clientlogin.php");
  exit();
}

// Include database connection
include('includes/dbconnection.php');

// Get client information
$clientId = $_SESSION['clientid'];
$clientPhone = $_SESSION['clientPhone'];

// Fetch real statistics for this client
$totalPackages = 0;
$delivered = 0;
$pending = 0;

if($clientPhone) {
    // Get total packages from courier table
    $totalQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier WHERE SenderContactnumber='$clientPhone'");
    $totalResult = mysqli_fetch_array($totalQuery);
    $totalPackages = $totalResult['count'];
    
    // Get delivered packages
    $deliveredQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier WHERE SenderContactnumber='$clientPhone' AND Status='Delivered'");
    $deliveredResult = mysqli_fetch_array($deliveredQuery);
    $delivered = $deliveredResult['count'];
    
    // Get pending requests from courier_request table
    $pendingQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier_request WHERE ClientPhone='$clientPhone' AND Status='Requested'");
    $pendingResult = mysqli_fetch_array($pendingQuery);
    $pending = $pendingResult['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - CMS Courier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            margin: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .welcome-content {
            position: relative;
            z-index: 2;
        }
        
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            animation: fadeInUp 1s ease-out;
        }
        
        .welcome-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        .stats-section {
            padding: 40px;
            background: white;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
            color: white;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-weight: 500;
        }
        
        .actions-section {
            padding: 40px;
            background: #f8f9fa;
        }
        
        .action-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            border: none;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: inherit;
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
            transition: all 0.3s ease;
        }
        
        .action-card:hover .action-icon {
            transform: scale(1.1);
        }
        
        .action-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .action-description {
            color: #666;
            line-height: 1.6;
        }
        
        .quick-actions {
            padding: 40px;
            background: white;
        }
        
        .quick-action-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 15px 30px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .logout-section {
            padding: 20px 40px;
            background: #f8f9fa;
            text-align: center;
        }
        
        .logout-btn {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
            color: white;
            text-decoration: none;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .shape {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="floating-shapes">
                <div class="shape"></div>
                <div class="shape"></div>
            </div>
            <div class="welcome-content">
                <h1 class="welcome-title">
                    <i class="fas fa-user-circle me-3"></i>
                    Welcome back, <?= htmlspecialchars($_SESSION['clientname']) ?>!
                </h1>
                <p class="welcome-subtitle">Manage your courier services and track your packages with ease</p>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-number"><?= $totalPackages ?></div>
                        <div class="stat-label">Total Packages</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?= $delivered ?></div>
                        <div class="stat-label">Delivered</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?= $pending ?></div>
                        <div class="stat-label">Pending Requests</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Actions Section -->
        <div class="actions-section">
            <h2 class="text-center mb-5">
                <i class="fas fa-cogs me-2"></i>What would you like to do today?
            </h2>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <a href="track.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="action-title">Track Courier</h3>
                        <p class="action-description">Track your packages in real-time and get detailed updates on your deliveries.</p>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="client-history.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="action-title">My Courier History</h3>
                        <p class="action-description">View all your past and current courier requests with detailed information.</p>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="createcourier.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <h3 class="action-title">Request Courier Pickup</h3>
                        <p class="action-description">Create a new courier request and schedule pickup for your packages.</p>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="request-status.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h3 class="action-title">Request Status</h3>
                        <p class="action-description">Check the status of your courier requests and see approval progress.</p>
                    </a>
                </div>
                <!-- <div class="col-lg-4 col-md-6">
                    <a href="profile.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h3 class="action-title">My Profile</h3>
                        <p class="action-description">Update your personal information and manage your account settings.</p>
                    </a>
                </div> -->
                                            <div class="col-lg-4 col-md-6">
                                <a href="payment.php" class="action-card">
                                    <div class="action-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <h3 class="action-title">Make Payment</h3>
                                    <p class="action-description">Pay for your accepted courier requests and complete transactions.</p>
                                </a>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <a href="support.php" class="action-card">
                                    <div class="action-icon">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <h3 class="action-title">Get Support</h3>
                                    <p class="action-description">Contact our support team for assistance with any issues or questions.</p>
                                </a>
                            </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="quick-actions">
            <h3 class="text-center mb-4">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </h3>
            <div class="text-center">
                <a href="track.php" class="quick-action-btn">
                    <i class="fas fa-search me-2"></i>Track Package
                </a>
                <a href="createcourier.php" class="quick-action-btn">
                    <i class="fas fa-plus me-2"></i>New Request
                </a>
                <a href="client-history.php" class="quick-action-btn">
                    <i class="fas fa-history me-2"></i>View History
                </a>
                <a href="request-status.php" class="quick-action-btn">
                    <i class="fas fa-clipboard-list me-2"></i>Check Status
                </a>
            </div>
        </div>

        <!-- Logout Section -->
        <div class="logout-section">
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease-out';
                    }
                });
            }, observerOptions);
            
            document.querySelectorAll('.stat-card, .action-card').forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>