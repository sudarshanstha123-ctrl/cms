<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmssid']==0)) {
  header('location:logout.php');
  } else{

//Code For Deletion
if($_GET['action']=='delete'){
$cid=intval($_GET['cid']);

$query=mysqli_query($con,"delete from tblcourier where  ID='$cid'");
if($query){
$query=mysqli_query($con,"delete from tblcouriertracking where  CourierId='$cid'");    
echo "<script>alert('Courier Record  deleted successfully.');</script>";
echo "<script type='text/javascript'> document.location = 'courier.php'; </script>";
} else {
echo "<script>alert('Something went wrong. Please try again.');</script>";
}

}

  ?>
<!doctype html>
<html lang="en">

    <head>
        <title>CMS Courier</title>

        <!-- DataTables -->
        <link href="../plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="../plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Responsive datatable examples -->
        <link href="../plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Multi Item Selection examples -->
        <link href="../plugins/datatables/select.bootstrap4.min.css" rel="stylesheet" type="text/css" />

        <!-- Switchery css -->
        <link href="../plugins/switchery/switchery.min.css" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

        <!-- App CSS -->
        <link href="assets/css/style.css" rel="stylesheet" type="text/css" />

        <!-- Modernizr js -->
        <script src="assets/js/modernizr.min.js"></script>

        <style>
        .courier-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .courier-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .courier-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            text-align: center;
        }

        .courier-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }

        .table-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-row {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f8f9fa;
        }

        .table-row:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .reference-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .action-btn {
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .courier-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 10px;
            padding: 0.5rem;
            margin: 0.25rem 0;
            font-size: 0.85rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.7;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #667eea;
        }

        .stats-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: #6c757d;
        }
        </style>

    </head>

    <body class="fixed-left">
      <div id="wrapper">
        <!-- Begin page -->
       
 <?php include_once('includes/header.php');?>
           <?php include_once('includes/leftbar.php');?>
<div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="courier-container">
                        <div class="container-fluid">
                            <div class="courier-card">
                                <div class="courier-header">
                                    <h2 class="text-white mb-0">
                                        <i class="fas fa-boxes me-3"></i> New Couriers
                                    </h2>
                                    <p class="text-white-50 mt-2 mb-0">Manage and process new courier requests</p>
                                </div>
                                
                                <div class="card-body p-4">
                                    <?php
                                    $ret=mysqli_query($con,"select *from tblcourier where Status='' ||  Status is null");
                                    $count=mysqli_num_rows($ret);
                                    ?>
                                    
                                    <!-- Statistics Section -->
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="stats-card">
                                                <div class="stats-number"><?= $count ?></div>
                                                <div class="stats-label">New Couriers</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="stats-card">
                                                <div class="stats-number">
                                                    <?php 
                                                    $total = mysqli_query($con,"select count(*) as total from tblcourier");
                                                    $total_count = mysqli_fetch_array($total)['total'];
                                                    echo $total_count;
                                                    ?>
                                                </div>
                                                <div class="stats-label">Total Couriers</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="stats-card">
                                                <div class="stats-number">
                                                    <?php 
                                                    $processed = mysqli_query($con,"select count(*) as processed from tblcourier where Status != '' AND Status IS NOT NULL");
                                                    $processed_count = mysqli_fetch_array($processed)['processed'];
                                                    echo $processed_count;
                                                    ?>
                                                </div>
                                                <div class="stats-label">Processed</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="courier-table">
                                        <div class="table-header">
                                            <h4 class="mb-0">
                                                <i class="fas fa-clipboard-list me-2"></i> New Courier List
                                            </h4>
                                        </div>
                                        
                                        <div class="table-responsive">
                                            <table id="datatable" class="table table-hover mb-0">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th class="px-4 py-3">S.NO</th>
                                                        <th class="px-4 py-3">Reference Number</th>
                                                        <th class="px-4 py-3">Sender Details</th>
                                                        <th class="px-4 py-3">Recipient Details</th>
                                                        <th class="px-4 py-3">Status</th>
                                                        <th class="px-4 py-3">Courier Date</th>
                                                        <th class="px-4 py-3 text-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $cnt=1;
                                                    if($count>0){
                                                        while ($row=mysqli_fetch_array($ret)) {
                                                    ?>
                                                    <tr class="table-row">
                                                        <td class="px-4 py-3"><?php echo $cnt;?></td>
                                                        <td class="px-4 py-3">
                                                            <span class="reference-badge"><?php echo $row['RefNumber'];?></span>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div class="courier-info">
                                                                <strong><?php echo $row['SenderName'];?></strong><br>
                                                                <small class="text-muted"><?php echo $row['SenderContactnumber'];?></small>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div class="courier-info">
                                                                <strong><?php echo $row['RecipientName'];?></strong><br>
                                                                <small class="text-muted"><?php echo $row['RecipientContactnumber'];?></small>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <?php 
                                                            $status=$row['Status'];
                                                            if($status==''): ?>
                                                                <span class="status-badge bg-warning">Pending</span>
                                                            <?php else: ?>
                                                                <span class="status-badge bg-success"><?php echo $status;?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div>
                                                                <strong><?php echo date('d M Y', strtotime($row['CourierDate']));?></strong><br>
                                                                <small class="text-muted"><?php echo date('h:i A', strtotime($row['CourierDate']));?></small>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <a href="add-courierdetail.php?cid=<?php echo $row['ID'];?>" class="btn btn-primary action-btn me-1">
                                                                <i class="fas fa-edit me-1"></i> Process
                                                            </a>
                                                            <a href="courier.php?action=delete&cid=<?php echo $row['ID'];?>" class="btn btn-danger action-btn" onclick="return confirm('Are you sure you want to delete this courier?')">
                                                                <i class="fas fa-trash me-1"></i> Delete
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php 
                                                        $cnt++;
                                                        }
                                                    } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="7" class="empty-state">
                                                            <i class="fas fa-inbox text-muted"></i>
                                                            <h5 class="mt-3 text-muted">No New Couriers</h5>
                                                            <p class="text-muted">All couriers have been processed or there are no new courier requests.</p>
                                                        </td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div class="text-center mt-4">
                                        <a href="dashboard.php" class="btn btn-secondary action-btn">
                                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                        </a>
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