<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']==0)) {
  header('location:logout.php');
  } else{
     ?>
<!doctype html>
<html lang="en">

    <head>
        <title>CMS|| Dashboard</title>

        <!--Morris Chart CSS -->
		<link rel="stylesheet" href="../plugins/morris/morris.css">

        <!-- Switchery css -->
        <link href="../plugins/switchery/switchery.min.css" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

        <!-- App CSS -->
        <link href="assets/css/style.css" rel="stylesheet" type="text/css" />

        <!-- Modernizr js -->
        <script src="assets/js/modernizr.min.js"></script>

        <style>
        .dashboard-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            text-align: center;
        }

        .stats-section {
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            border: none;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: #6c757d;
        }

        .stat-card.total-courier {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-card.new-courier {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .stat-card.pickup {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .stat-card.intransit {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }

        .stat-card.delivered {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }

        .alert-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .alert-pending {
            background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            border: none;
            border-radius: 15px;
            padding: 1.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border: none;
            border-radius: 15px;
            padding: 1.5rem;
        }

        .alert-danger {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border: none;
            border-radius: 15px;
            padding: 1.5rem;
        }

        .action-btn {
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .debug-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border: none;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .debug-warning {
            background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            border: none;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        </style>

    </head>

    <body class="fixed-left">

        <!-- Begin page -->
        <div id="wrapper">

            <?php include_once('includes/header.php');?>
           <?php include_once('includes/leftbar.php');?>

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="dashboard-container">
                        <div class="container-fluid">
                            <div class="dashboard-card">
                                <div class="dashboard-header">
                                    <h2 class="text-white mb-0">
                                        <i class="fas fa-tachometer-alt me-3"></i> Staff Dashboard
                                    </h2>
                                    <p class="text-white-50 mt-2 mb-0">Welcome back! Here's an overview of your branch operations</p>
                                </div>
                                
                                <div class="card-body p-4">
                                    <!-- Debug Information -->
                                    <?php if(isset($_SESSION['staffbranch'])): ?>
                                    <div class="debug-info">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h5 class="mb-1">
                                                    <i class="fas fa-info-circle me-2"></i> Staff Information
                                                </h5>
                                                <p class="mb-0">
                                                    <strong>Branch:</strong> <?= $_SESSION['staffbranch'] ?> | 
                                                    <strong>Staff ID:</strong> <?= $_SESSION['cmssid'] ?>
                                                </p>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <span class="badge bg-success fs-6">Active Session</span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div class="debug-warning">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h5 class="mb-1">
                                                    <i class="fas fa-exclamation-triangle me-2"></i> Staff Branch Not Set
                                                </h5>
                                                <p class="mb-0">
                                                    <strong>Staff ID:</strong> <?= $_SESSION['cmssid'] ?>
                                                </p>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <span class="badge bg-warning fs-6">Configuration Required</span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <!-- Courier Requests Section -->
                                    <?php 
                                    $staff_branch = isset($_SESSION['staffbranch']) ? $_SESSION['staffbranch'] : '';
                                    if($staff_branch) {
                                        $pending_requests = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier_request WHERE Status='Requested' AND SenderBranch='$staff_branch'");
                                        $request_count = mysqli_fetch_array($pending_requests)['count'];
                                        
                                        if($request_count > 0) {
                                        ?>
                                        <div class="alert-pending">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h5 class="mb-2">
                                                        <i class="fas fa-bell me-2"></i> New Courier Requests
                                                    </h5>
                                                    <p class="mb-0">You have <strong><?= $request_count ?></strong> pending courier request(s) waiting for your approval.</p>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <a href="request.php" class="btn btn-warning action-btn">
                                                        <i class="fas fa-eye me-2"></i> View Requests
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } else { ?>
                                        <div class="alert-success">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h5 class="mb-2">
                                                        <i class="fas fa-check-circle me-2"></i> No Pending Requests
                                                    </h5>
                                                    <p class="mb-0">All courier requests for <?= $staff_branch ?> branch have been processed.</p>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <a href="request.php" class="btn btn-success action-btn">
                                                        <i class="fas fa-eye me-2"></i> View All Requests
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php }
                                    } else { ?>
                                        <div class="alert-danger">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h5 class="mb-2">
                                                        <i class="fas fa-exclamation-triangle me-2"></i> Configuration Error
                                                    </h5>
                                                    <p class="mb-0">Staff branch not configured. Please contact administrator.</p>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <span class="badge bg-danger fs-6">Action Required</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <!-- Statistics Section -->
                                    <div class="stats-section">
                                        <div class="row">
                                            <?php $query=mysqli_query($con,"Select * from tblcourier ");
                                            $usercount=mysqli_num_rows($query);
                                            ?>
                                            <div class="col-md-6 col-xl-3">
                                                <div class="stat-card total-courier">
                                                    <div class="stat-icon">
                                                        <i class="fas fa-shipping-fast"></i>
                                                    </div>
                                                    <div class="stat-number"><?php echo $usercount;?></div>
                                                    <div class="stat-label">Total Courier</div>
                                                    <a href="total-courier.php" class="text-white text-decoration-none">
                                                        <small>View Details <i class="fas fa-arrow-right ms-1"></i></small>
                                                    </a>
                                                </div>
                                            </div>

                                            <?php $query=mysqli_query($con,"Select * from tblcourier where Status is null || Status=''");
                                            $newcount=mysqli_num_rows($query);
                                            ?>
                                            <div class="col-md-6 col-xl-3">
                                                <div class="stat-card new-courier">
                                                    <div class="stat-icon">
                                                        <i class="fas fa-box-open"></i>
                                                    </div>
                                                    <div class="stat-number"><?php echo $newcount;?></div>
                                                    <div class="stat-label">New Courier</div>
                                                    <a href="courier.php" class="text-white text-decoration-none">
                                                        <small>View Details <i class="fas fa-arrow-right ms-1"></i></small>
                                                    </a>
                                                </div>
                                            </div>

                                            <?php $query1=mysqli_query($con,"Select * from  tblcourier where Status ='Courier Pickup'");
                                            $pickcount=mysqli_num_rows($query1);
                                            ?>
                                            <div class="col-md-6 col-xl-3">
                                                <div class="stat-card pickup">
                                                    <div class="stat-icon">
                                                        <i class="fas fa-truck-loading"></i>
                                                    </div>
                                                    <div class="stat-number"><?php echo $pickcount;?></div>
                                                    <div class="stat-label">Courier Pickup</div>
                                                    <a href="courierpickup.php" class="text-white text-decoration-none">
                                                        <small>View Details <i class="fas fa-arrow-right ms-1"></i></small>
                                                    </a>
                                                </div>
                                            </div>

                                            <?php $query2=mysqli_query($con,"Select * from  tblcourier where Status ='Intransit'");
                                            $intransitcount=mysqli_num_rows($query2);
                                            ?>
                                            <div class="col-md-6 col-xl-3">
                                                <div class="stat-card intransit">
                                                    <div class="stat-icon">
                                                        <i class="fas fa-route"></i>
                                                    </div>
                                                    <div class="stat-number"><?php echo $intransitcount;?></div>
                                                    <div class="stat-label">In Transit</div>
                                                    <a href="intransit.php" class="text-white text-decoration-none">
                                                        <small>View Details <i class="fas fa-arrow-right ms-1"></i></small>
                                                    </a>
                                                </div>
                                            </div>

                                            <?php $query3=mysqli_query($con,"Select * from  tblcourier where Status ='Delivered'");
                                            $deliveredcount=mysqli_num_rows($query3);
                                            ?>
                                            <div class="col-md-6 col-xl-3">
                                                <div class="stat-card delivered">
                                                    <div class="stat-icon">
                                                        <i class="fas fa-home"></i>
                                                    </div>
                                                    <div class="stat-number"><?php echo $deliveredcount;?></div>
                                                    <div class="stat-label">Delivered</div>
                                                    <a href="delivered.php" class="text-white text-decoration-none">
                                                        <small>View Details <i class="fas fa-arrow-right ms-1"></i></small>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
<?php } ?>