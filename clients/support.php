<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['clientid'])) {
    header("Location: clientlogin.php");
    exit();
}

$clientId = $_SESSION['clientid'];
$clientName = $_SESSION['clientname'];
$clientPhone = $_SESSION['clientPhone'];
$clientEmail = $_SESSION['clientEmail'];

$success_message = '';
$error_message = '';

// Handle complaint submission
if (isset($_POST['submit_complaint'])) {
    $complaintType = mysqli_real_escape_string($con, $_POST['complaint_type']);
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $priority = mysqli_real_escape_string($con, $_POST['priority']);
    $trackingNumber = mysqli_real_escape_string($con, $_POST['tracking_number']);
    
    $currentDate = date('Y-m-d H:i:s');
    
    // Generate ticket number
    $ticketNumber = mt_rand(100000, 999999);
    
    $query = mysqli_query($con, "INSERT INTO tblcomplains (
        TicketNumber, TrackingNumber, NatureofComplain, IssuesDesc, CompDate, Status
    ) VALUES (
        '$ticketNumber', '$trackingNumber', '$subject', '$description', '$currentDate', 'Open'
    )");
    
    if ($query) {
        $success_message = "Complaint submitted successfully! Your ticket number is: $ticketNumber";
    } else {
        $error_message = "Error submitting complaint. Please try again.";
    }
}

// Get client's recent complaints
$recentComplaints = mysqli_query($con, "SELECT * FROM tblcomplains ORDER BY CompDate DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support & Complaints - CMS Courier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .support-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            margin: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            animation: fadeInUp 1s ease-out;
        }
        
        .header-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        .content-section {
            padding: 40px;
            background: white;
        }
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border: none;
        }
        
        .form-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-submit {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
            color: white;
        }
        
        .complaints-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .table-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            font-weight: 600;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-open {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-closed {
            background: #d4edda;
            color: #155724;
        }
        
        .back-btn {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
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
    <div class="support-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="floating-shapes">
                <div class="shape"></div>
                <div class="shape"></div>
            </div>
            <div class="header-content">
                <h1 class="header-title">
                    <i class="fas fa-headset me-3"></i>Support & Complaints
                </h1>
                <p class="header-subtitle">We're here to help! Submit your complaints and get assistance</p>
            </div>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <!-- Back Button -->
            <a href="clientdashboard.php" class="back-btn">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>

            <!-- Success/Error Messages -->
            <?php if($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Complaint Form -->
                <div class="col-lg-8">
                    <div class="form-card">
                        <h3 class="form-title">
                            <i class="fas fa-edit me-2"></i>Submit a Complaint
                        </h3>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="complaint_type" class="form-label">
                                        <i class="fas fa-tag me-1"></i>Complaint Type
                                    </label>
                                    <select class="form-select" name="complaint_type" required>
                                        <option value="">Select complaint type</option>
                                        <option value="Delivery Issue">Delivery Issue</option>
                                        <option value="Package Damage">Package Damage</option>
                                        <option value="Tracking Problem">Tracking Problem</option>
                                        <option value="Service Quality">Service Quality</option>
                                        <option value="Billing Issue">Billing Issue</option>
                                        <option value="Staff Behavior">Staff Behavior</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="priority" class="form-label">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Priority
                                    </label>
                                    <select class="form-select" name="priority" required>
                                        <option value="">Select priority</option>
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                        <option value="Urgent">Urgent</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-heading me-1"></i>Subject
                                </label>
                                <input type="text" class="form-control" name="subject" 
                                       placeholder="Brief description of your complaint" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tracking_number" class="form-label">
                                    <i class="fas fa-search me-1"></i>Tracking Number (Optional)
                                </label>
                                <input type="text" class="form-control" name="tracking_number" 
                                       placeholder="Enter tracking number if related to a specific package">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left me-1"></i>Detailed Description
                                </label>
                                <textarea class="form-control" name="description" rows="5" 
                                          placeholder="Please provide detailed information about your complaint..." required></textarea>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" name="submit_complaint" class="btn btn-submit">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Complaint
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Information Cards -->
                <div class="col-lg-4">
                    <div class="info-card">
                        <div class="d-flex align-items-center">
                            <div class="info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Response Time</h5>
                                <p class="mb-0 text-muted">We aim to respond within 24 hours</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="d-flex align-items-center">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Phone Support</h5>
                                <p class="mb-0 text-muted">Call us: +1 234 567 8900</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="d-flex align-items-center">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Email Support</h5>
                                <p class="mb-0 text-muted">support@cmscourier.com</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="d-flex align-items-center">
                            <div class="info-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">What to Include</h5>
                                <p class="mb-0 text-muted">• Clear description of the issue<br>• Relevant tracking numbers<br>• Date and time of incident</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Complaints -->
            <div class="mt-5">
                <h3 class="mb-4">
                    <i class="fas fa-history me-2"></i>Recent Complaints
                </h3>
                
                <?php if(mysqli_num_rows($recentComplaints) > 0): ?>
                    <div class="complaints-table">
                        <div class="table-header">
                            <div class="row">
                                <div class="col-md-2">Ticket Number</div>
                                <div class="col-md-2">Tracking Number</div>
                                <div class="col-md-3">Nature of Complaint</div>
                                <div class="col-md-3">Description</div>
                                <div class="col-md-2">Status</div>
                                <div class="col-md-1">Date</div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    <?php while($complaint = mysqli_fetch_array($recentComplaints)): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary"><?= $complaint['TicketNumber'] ?></span>
                                            </td>
                                            <td>
                                                <?php if($complaint['TrackingNumber']): ?>
                                                    <span class="badge bg-info"><?= $complaint['TrackingNumber'] ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $complaint['NatureofComplain'] ?></td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="<?= $complaint['IssuesDesc'] ?>">
                                                    <?= $complaint['IssuesDesc'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = $complaint['Status'] == 'Open' ? 'status-open' : 'status-closed';
                                                ?>
                                                <span class="status-badge <?= $statusClass ?>"><?= $complaint['Status'] ?></span>
                                            </td>
                                            <td>
                                                <small><?= date('d M Y', strtotime($complaint['CompDate'])) ?></small>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-muted">No Complaints Yet</h5>
                        <p class="text-muted">You haven't submitted any complaints yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 