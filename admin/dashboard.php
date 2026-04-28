<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['cmsaid'])) {
    header("Location: index.php");
    exit();
}

// Get statistics
$totalCouriersQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier");
$totalCouriers = mysqli_fetch_array($totalCouriersQuery)['count'];

$totalRequestsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier_request");
$totalRequests = mysqli_fetch_array($totalRequestsQuery)['count'];

$totalClientsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblclients");
$totalClients = mysqli_fetch_array($totalClientsQuery)['count'];

$totalStaffQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblstaff");
$totalStaff = mysqli_fetch_array($totalStaffQuery)['count'];

$totalBranchesQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblbranch");
$totalBranches = mysqli_fetch_array($totalBranchesQuery)['count'];

$totalComplaintsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcomplains");
$totalComplaints = mysqli_fetch_array($totalComplaintsQuery)['count'];

$openComplaintsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcomplains WHERE Status='Open'");
$openComplaints = mysqli_fetch_array($openComplaintsQuery)['count'];

$totalPaymentsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM tblpayments");
$totalPayments = mysqli_fetch_array($totalPaymentsQuery)['count'];

$totalRevenueQuery = mysqli_query($con, "SELECT SUM(Amount) as total FROM tblpayments");
$totalRevenue = mysqli_fetch_array($totalRevenueQuery)['total'] ?? 0;


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CMS Courier</title>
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
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .content-section {
            padding: 40px;
            background: white;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border: none;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #6c757d;
            font-weight: 500;
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border: none;
        }
        
        .quick-action-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #333;
            display: block;
        }
        
        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            color: #333;
            text-decoration: none;
        }
        
        .quick-action-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        
        .revenue-card {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        
        .balance-card {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
        }
        
        .complaints-card {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: white;
        }
        
        .requests-card {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
        }
        
        .couriers-card {
            background: linear-gradient(135deg, #6f42c1, #5a32a3);
            color: white;
        }
        
        .clients-card {
            background: linear-gradient(135deg, #fd7e14, #e55a00);
            color: white;
        }
        
        .staff-card {
            background: linear-gradient(135deg, #20c997, #1ea085);
            color: white;
        }
        
        .branches-card {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }
        
        .payments-card {
            background: linear-gradient(135deg, #6c757d, #545b62);
            color: white;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="header-section">
            <h1 class="mb-3">
                <i class="fas fa-tachometer-alt me-3"></i>Admin Dashboard
            </h1>
            <p class="mb-0">Welcome back! Here's your business overview</p>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <!-- Statistics Cards -->
            <div class="row mb-5">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card revenue-card">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-number">NPR <?= number_format($totalRevenue, 2) ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stat-card payments-card">
                        <div class="stat-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="stat-number"><?= $totalPayments ?></div>
                        <div class="stat-label">Total Payments</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card complaints-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-number"><?= $openComplaints ?></div>
                        <div class="stat-label">Open Complaints</div>
                    </div>
                </div>
            </div>

            <!-- Business Statistics -->
            <div class="row mb-5">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card couriers-card">
                        <div class="stat-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="stat-number"><?= $totalCouriers ?></div>
                        <div class="stat-label">Total Couriers</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card requests-card">
                        <div class="stat-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="stat-number"><?= $totalRequests ?></div>
                        <div class="stat-label">Total Requests</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card clients-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number"><?= $totalClients ?></div>
                        <div class="stat-label">Total Clients</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card staff-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="stat-number"><?= $totalStaff ?></div>
                        <div class="stat-label">Total Staff</div>
                    </div>
                </div>
            </div>



            <!-- Quick Actions -->
            <div class="row">
                <div class="col-12">
                    <h4 class="mb-4">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h4>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="payments.php" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h5>Payment History</h5>
                        <p class="mb-0">View all transactions</p>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="complaints.php" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h5>Complaints</h5>
                        <p class="mb-0">Manage client complaints</p>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="add-staff.php" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5>Add Staff</h5>
                        <p class="mb-0">Add new staff members</p>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="add-branch.php" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h5>Add Branch</h5>
                        <p class="mb-0">Add new branches</p>
                    </a>
                </div>


            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>