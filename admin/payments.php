<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['cmsaid'])) {
    header("Location: index.php");
    exit();
}

$success_message = '';
$error_message = '';

// Get all payments
$payments = mysqli_query($con, "SELECT p.*, r.RequestNumber, r.ClientName, r.RecipientName 
    FROM tblpayments p 
    LEFT JOIN tblcourier_request r ON p.RequestID = r.ID 
    ORDER BY p.CreatedDate DESC");

// Get statistics
$total_payments = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as count FROM tblpayments"))['count'];
$completed_payments = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as count FROM tblpayments WHERE PaymentStatus='Completed'"))['count'];
$pending_payments = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as count FROM tblpayments WHERE PaymentStatus='Pending'"))['count'];
$total_amount = mysqli_fetch_array(mysqli_query($con, "SELECT SUM(Amount) as total FROM tblpayments WHERE PaymentStatus='Completed'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        
        .main-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 20px;
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .stats-section {
            padding: 30px;
            background: white;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-weight: 500;
        }
        
        .payments-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin: 20px;
        }
        
        .table-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            font-weight: 600;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-failed { background: #f8d7da; color: #721c24; }
        .status-refunded { background: #e2e3e5; color: #383d41; }
        
        .amount-display {
            font-weight: 600;
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header Section -->
        <div class="header-section">
            <h1><i class="fas fa-credit-card me-3"></i>Payment Management</h1>
            <p>View and manage all payment transactions</p>
        </div>

        <!-- Statistics Section -->
        <div class="stats-section">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $total_payments ?></div>
                        <div class="stat-label">Total Payments</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $completed_payments ?></div>
                        <div class="stat-label">Completed</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $pending_payments ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">NPR <?= number_format($total_amount, 2) ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="payments-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-header">
                        <tr>
                            <th>Payment ID</th>
                            <th>Request #</th>
                            <th>Client</th>
                            <th>Recipient</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($payments) > 0): ?>
                            <?php while($payment = mysqli_fetch_array($payments)): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary"><?= $payment['PaymentID'] ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= $payment['RequestNumber'] ?></span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?= $payment['ClientName'] ?></strong><br>
                                            <small class="text-muted"><?= $payment['ClientPhone'] ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?= $payment['RecipientName'] ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="amount-display">NPR <?= number_format($payment['Amount'], 2) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= $payment['PaymentMethod'] ?></span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = '';
                                        switch($payment['PaymentStatus']) {
                                            case 'Completed': $statusClass = 'status-completed'; break;
                                            case 'Pending': $statusClass = 'status-pending'; break;
                                            case 'Failed': $statusClass = 'status-failed'; break;
                                            case 'Refunded': $statusClass = 'status-refunded'; break;
                                        }
                                        ?>
                                        <span class="status-badge <?= $statusClass ?>"><?= $payment['PaymentStatus'] ?></span>
                                    </td>
                                    <td>
                                        <?php if($payment['TransactionID']): ?>
                                            <small class="text-muted"><?= $payment['TransactionID'] ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small><?= date('d M Y', strtotime($payment['CreatedDate'])) ?></small>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="mt-3 text-muted">No Payments Found</h5>
                                    <p class="text-muted">No payment transactions have been recorded yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 