<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']==0)) {
  header('location:logout.php');
  } else{

//Code For Deletion
if($_GET['action']=='delete'){
$sid=intval($_GET['sid']);

$query=mysqli_query($con,"delete from tblstaff where  ID='$sid'");
if($query){
echo "<script>alert('Staff Record deleted successfully.');</script>";
echo "<script type='text/javascript'> document.location = 'manage-staff.php'; </script>";
} else {
echo "<script>alert('Something went wrong. Please try again.');</script>";
}

}

  ?>
<!doctype html>
<html lang="en">

    <head>
        <title>CMS Manage Staff</title>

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
        .staff-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .staff-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .staff-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            text-align: center;
        }

        .staff-table {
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

        .staff-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 10px;
            padding: 0.5rem;
            margin: 0.25rem 0;
            font-size: 0.85rem;
        }

        .branch-badge {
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
                    <div class="staff-container">
                        <div class="container-fluid">
                            <div class="staff-card">
                                <div class="staff-header">
                                    <h2 class="text-white mb-0">
                                        <i class="fas fa-users me-3"></i> Manage Staff
                                    </h2>
                                    <p class="text-white-50 mt-2 mb-0">View and manage all staff members</p>
                                </div>
                                
                                <div class="card-body p-4">
                                    <?php
                                    $ret=mysqli_query($con,"select *from tblstaff");
                                    $count=mysqli_num_rows($ret);
                                    ?>
                                    
                                    <!-- Statistics Section -->
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="stats-card">
                                                <div class="stats-number"><?= $count ?></div>
                                                <div class="stats-label">Total Staff</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="stats-card">
                                                <div class="stats-number">
                                                    <?php 
                                                    $branches = mysqli_query($con,"select count(distinct BranchName) as branches from tblstaff");
                                                    $branch_count = mysqli_fetch_array($branches)['branches'];
                                                    echo $branch_count;
                                                    ?>
                                                </div>
                                                <div class="stats-label">Branches</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="stats-card">
                                                <div class="stats-number">
                                                    <?php 
                                                    $active = mysqli_query($con,"select count(*) as active from tblstaff where StaffEmail != ''");
                                                    $active_count = mysqli_fetch_array($active)['active'];
                                                    echo $active_count;
                                                    ?>
                                                </div>
                                                <div class="stats-label">Active Staff</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="staff-table">
                                        <div class="table-header">
                                            <h4 class="mb-0">
                                                <i class="fas fa-clipboard-list me-2"></i> Staff List
                                            </h4>
                                        </div>
                                        
                                        <div class="table-responsive">
                                            <table id="datatable" class="table table-hover mb-0">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th class="px-4 py-3">S.NO</th>
                                                        <th class="px-4 py-3">Staff Name</th>
                                                        <th class="px-4 py-3">Branch</th>
                                                        <th class="px-4 py-3">Contact Details</th>
                                                        <th class="px-4 py-3">Email</th>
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
                                                            <div class="staff-info">
                                                                <strong><?php echo $row['StaffName'];?></strong>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <span class="branch-badge"><?php echo $row['BranchName'];?></span>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div class="staff-info">
                                                                <strong><?php echo $row['StaffMobilenumber'];?></strong>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div class="staff-info">
                                                                <strong><?php echo $row['StaffEmail'];?></strong>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <a href="edit-staff-detail.php?editid=<?php echo $row['ID'];?>" class="btn btn-primary action-btn me-1">
                                                                <i class="fas fa-edit me-1"></i> Edit
                                                            </a>
                                                            <a href="manage-staff.php?action=delete&sid=<?php echo $row['ID'];?>" class="btn btn-danger action-btn" onclick="return confirm('Are you sure you want to delete this staff member? This action cannot be undone.')">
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
                                                        <td colspan="6" class="empty-state">
                                                            <i class="fas fa-users text-muted"></i>
                                                            <h5 class="mt-3 text-muted">No Staff Members</h5>
                                                            <p class="text-muted">No staff members have been added yet.</p>
                                                            <a href="add-staff.php" class="btn btn-primary action-btn">
                                                                <i class="fas fa-plus me-2"></i> Add Staff
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div class="text-center mt-4">
                                        <a href="add-staff.php" class="btn btn-success action-btn me-2">
                                            <i class="fas fa-plus me-2"></i> Add New Staff
                                        </a>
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

        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.nicescroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="../plugins/switchery/switchery.min.js"></script>

        <!-- Required datatable js -->
        <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="../plugins/datatables/dataTables.bootstrap4.min.js"></script>
        <!-- Buttons examples -->
        <script src="../plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="../plugins/datatables/buttons.bootstrap4.min.js"></script>
        <script src="../plugins/datatables/jszip.min.js"></script>
        <script src="../plugins/datatables/pdfmake.min.js"></script>
        <script src="../plugins/datatables/vfs_fonts.js"></script>
        <script src="../plugins/datatables/buttons.html5.min.js"></script>
        <script src="../plugins/datatables/buttons.print.min.js"></script>

        <!-- Key Tables -->
        <script src="../plugins/datatables/dataTables.keyTable.min.js"></script>

        <!-- Responsive examples -->
        <script src="../plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="../plugins/datatables/responsive.bootstrap4.min.js"></script>

        <!-- Selection table -->
        <script src="../plugins/datatables/dataTables.select.min.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

        <script>
            $(document).ready(function() {

                // Default Datatable
                $('#datatable').DataTable();

                //Buttons examples
                var table = $('#datatable-buttons').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                // Key Tables

                $('#key-table').DataTable({
                    keys: true
                });

                // Responsive Datatable
                $('#responsive-datatable').DataTable();

                // Multi Selection Datatable
                $('#selection-datatable').DataTable({
                    select: {
                        style: 'multi'
                    }
                });

                table.buttons().container()
                        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
            } );

        </script>

    </body>
</html>
<?php } ?> 