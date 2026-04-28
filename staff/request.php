<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['cmssid'])) {
    header("Location: index.php");
    exit();
}

$staff_branch = $_SESSION['staffbranch'];
$success_message = '';
$error_message = '';

// Handle request acceptance with price
if (isset($_POST['accept_request'])) {
    $requestId = mysqli_real_escape_string($con, $_POST['request_id']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    
    $query = mysqli_query($con, "UPDATE tblcourier_request SET 
        Status = 'Accepted', 
        Price = '$price',
        PaymentStatus = 'Pending',
        AcceptedBy = '$staff_branch',
        AcceptedDate = NOW() 
        WHERE ID = '$requestId'");
    
    if ($query) {
        $success_message = "Request accepted! Payment status set to pending.";
    } else {
        $error_message = "Error accepting request. Please try again.";
    }
}

// Handle payment completion
if (isset($_POST['mark_paid'])) {
    $requestId = mysqli_real_escape_string($con, $_POST['request_id']);
    $paymentId = mysqli_real_escape_string($con, $_POST['payment_id']);
    
    $query = mysqli_query($con, "UPDATE tblcourier_request SET 
        PaymentStatus = 'Completed',
        PaymentID = '$paymentId'
        WHERE ID = '$requestId'");
    
    if ($query) {
        $success_message = "Payment marked as completed!";
    } else {
        $error_message = "Error updating payment status. Please try again.";
    }
}

// Get requests for this branch
$requests = mysqli_query($con, "SELECT * FROM tblcourier_request WHERE SenderBranch='$staff_branch' ORDER BY RequestDate DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courier Requests - Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 20px;
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .requests-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }
        
        .table-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .request-badge {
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
        
        .table-row {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f8f9fa;
        }
        
        .table-row:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .request-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 10px;
            padding: 0.5rem;
            margin: 0.25rem 0;
            font-size: 0.85rem;
        }
        
        .parcel-info {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 10px;
            padding: 0.5rem;
            margin: 0.25rem 0;
            font-size: 0.85rem;
        }
        
        .payment-info {
            background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            border-radius: 10px;
            padding: 0.5rem;
            margin: 0.25rem 0;
            font-size: 0.85rem;
        }
        
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            transform: translateY(-2px);
        }
        
        .alert-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
    </style>
</head>
<body>

    <div class="main-container">
        <div class="header-section">
            <h2 class="mb-0">
                <i class="fas fa-clipboard-list me-3"></i> Manage Courier Requests
            </h2>
            <p class="text-white-50 mt-2 mb-0">Review and manage courier requests for <?= $staff_branch ?> branch</p>
        </div>

        <?php if($success_message): ?>
        <div class="alert-section">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php endif; ?>

        <?php if($error_message): ?>
        <div class="alert-section">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php endif; ?>

        <div class="requests-table">
            <div class="table-header">
                <h4 class="mb-0">
                    <i class="fas fa-list me-2"></i> Courier Requests
                </h4>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-4 py-3">Request Number</th>
                            <th class="px-4 py-3">Request Date</th>
                            <th class="px-4 py-3">Client Details</th>
                            <th class="px-4 py-3">Recipient</th>
                            <th class="px-4 py-3">Parcel Details</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_requests = mysqli_num_rows($requests);
                        if($total_requests > 0):
                            while($row = mysqli_fetch_array($requests)): 
                        ?>
                        <tr class="table-row">
                            <td class="px-4 py-3">
                                <span class="request-badge"><?= $row['RequestNumber'] ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <div>
                                    <strong><?= date('d M Y', strtotime($row['RequestDate'])) ?></strong><br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($row['RequestDate'])) ?></small>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="request-info">
                                    <strong><?= $row['ClientName'] ?></strong><br>
                                    <small class="text-muted"><?= $row['ClientPhone'] ?></small>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="request-info">
                                    <strong><?= $row['RecipientName'] ?></strong><br>
                                    <small class="text-muted"><?= $row['RecipientAddress'] ?></small>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="parcel-info">
                                    <strong><?= $row['CourierDes'] ?></strong><br>
                                    <small class="text-muted">
                                        Weight: <?= $row['ParcelWeight'] ?>kg | 
                                        Size: <?= $row['ParcelDimensionlen'] ?>×<?= $row['ParcelDimensionwidth'] ?>×<?= $row['ParcelDimensionheight'] ?>cm
                                    </small>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <?php
                                $status = $row['Status'];
                                if($status == 'Requested') {
                                    echo '<span class="status-badge bg-warning">Pending Approval</span>';
                                } elseif($status == 'Accepted') {
                                    echo '<span class="status-badge bg-success">Accepted</span>';
                                } elseif($status == 'Rejected') {
                                    echo '<span class="status-badge bg-danger">Rejected</span>';
                                } else {
                                    echo '<span class="status-badge bg-secondary">' . $status . '</span>';
                                }
                                ?>
                            </td>
                            <td class="px-4 py-3">
                                <?php if($row['Status'] == 'Accepted'): ?>
                                    <?php if($row['PaymentStatus'] == 'Pending'): ?>
                                        <div class="payment-info">
                                            <span class="status-badge bg-warning">Payment Pending</span><br>
                                            <small class="text-warning">NPR <?= number_format($row['Price'], 2) ?></small>
                                        </div>
                                    <?php elseif($row['PaymentStatus'] == 'Completed'): ?>
                                        <div class="payment-info">
                                            <span class="status-badge bg-success">Payment Complete</span><br>
                                            <small class="text-success">ID: <?= $row['PaymentID'] ?></small>
                                        </div>
                                    <?php else: ?>
                                        <span class="status-badge bg-info">No Payment Info</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php if($row['Status'] == 'Requested'): ?>
                                    <button class="btn btn-success action-btn me-1" data-bs-toggle="modal" data-bs-target="#acceptModal<?= $row['ID'] ?>">
                                        <i class="fas fa-check me-1"></i> Accept
                                    </button>
                                    <button class="btn btn-danger action-btn" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $row['ID'] ?>">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </button>
                                <?php elseif($row['Status'] == 'Accepted' && $row['PaymentStatus'] == 'Pending'): ?>
                                    <button class="btn btn-warning action-btn" data-bs-toggle="modal" data-bs-target="#paymentModal<?= $row['ID'] ?>">
                                        <i class="fas fa-credit-card me-1"></i> Mark Paid
                                    </button>
                                <?php elseif($row['Status'] == 'Accepted' && $row['PaymentStatus'] == 'Completed'): ?>
                                    <span class="text-success small">Ready for Processing</span>
                                <?php else: ?>
                                    <span class="text-muted small">No Action Required</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Accept Modal -->
                        <div class="modal fade" id="acceptModal<?= $row['ID'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="fas fa-check-circle me-2"></i>Accept Request
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <p>Set the price for courier request <strong><?= $row['RequestNumber'] ?></strong></p>
                                            <div class="mb-3">
                                                <label class="form-label">Price (NPR)</label>
                                                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                                                <input type="hidden" name="request_id" value="<?= $row['ID'] ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="accept_request" class="btn btn-success">
                                                <i class="fas fa-check me-2"></i>Accept Request
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Modal -->
                        <div class="modal fade" id="paymentModal<?= $row['ID'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="fas fa-credit-card me-2"></i>Mark Payment Complete
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <p>Mark payment as completed for request <strong><?= $row['RequestNumber'] ?></strong></p>
                                            <div class="mb-3">
                                                <label class="form-label">Payment ID</label>
                                                <input type="text" name="payment_id" class="form-control" required>
                                                <input type="hidden" name="request_id" value="<?= $row['ID'] ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="mark_paid" class="btn btn-warning">
                                                <i class="fas fa-credit-card me-2"></i>Mark as Paid
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="fas fa-inbox text-muted"></i>
                                <h5 class="mt-3 text-muted">No Courier Requests</h5>
                                <p class="text-muted">No courier requests found for <?= $staff_branch ?> branch.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="text-center mb-4">
            <a href="dashboard.php" class="btn btn-secondary action-btn">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
