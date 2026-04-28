<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['clientid'])) {
    header("Location: clientlogin.php");
    exit();
}

$clientPhone = $_SESSION['clientPhone'];
$clientName = $_SESSION['clientname'];
?>

<?php include_once('includes/header.php'); ?>

<style>
.status-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.status-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.status-header {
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
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    margin-bottom: 1rem;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.stat-card.bg-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.stat-card.bg-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
}

.stat-card.bg-success {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
}

.status-table {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.table-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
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

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-state i {
    font-size: 5rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.parcel-info {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    border-radius: 10px;
    padding: 0.5rem;
    margin: 0.25rem 0;
    font-size: 0.85rem;
}

.recipient-info {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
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
</style>

<div class="status-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="status-card">
                    <div class="status-header">
                        <h2 class="text-white mb-0">
                            <i class="fas fa-clipboard-list me-3"></i> My Courier Request Status
                        </h2>
                        <p class="text-white-50 mt-2 mb-0">Track the status of all your courier requests</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php
                        $requests = mysqli_query($con, "SELECT * FROM tblcourier_request WHERE ClientPhone='$clientPhone' ORDER BY RequestDate DESC");
                        $total_requests = mysqli_num_rows($requests);
                        ?>
                        
                        <!-- Statistics Section -->
                        <div class="stats-section">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stat-card bg-info text-white">
                                        <div class="stat-number"><?= $total_requests ?></div>
                                        <div class="stat-label">Total Requests</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                    $pending = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier_request WHERE ClientPhone='$clientPhone' AND Status='Requested'");
                                    $pending_count = mysqli_fetch_array($pending)['count'];
                                    ?>
                                    <div class="stat-card bg-warning text-white">
                                        <div class="stat-number"><?= $pending_count ?></div>
                                        <div class="stat-label">Pending Approval</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                    $accepted = mysqli_query($con, "SELECT COUNT(*) as count FROM tblcourier_request WHERE ClientPhone='$clientPhone' AND Status='Accepted'");
                                    $accepted_count = mysqli_fetch_array($accepted)['count'];
                                    ?>
                                    <div class="stat-card bg-success text-white">
                                        <div class="stat-number"><?= $accepted_count ?></div>
                                        <div class="stat-label">Accepted Requests</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if($total_requests > 0): ?>
                            <div class="status-table">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-header">
                                            <tr>
                                                <th class="px-4 py-3">Request Number</th>
                                                <th class="px-4 py-3">Request Date</th>
                                                <th class="px-4 py-3">Recipient</th>
                                                <th class="px-4 py-3">Parcel Details</th>
                                                <th class="px-4 py-3">Status</th>
                                                <th class="px-4 py-3">Courier Reference</th>
                                                <th class="px-4 py-3 text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = mysqli_fetch_array($requests)): ?>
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
                                                        <div class="recipient-info">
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
                                                            if($row['PaymentStatus'] == 'Pending') {
                                                                echo '<span class="status-badge bg-warning">Payment Pending</span>';
                                                                echo '<div class="payment-info">NPR ' . number_format($row['Price'], 2) . '</div>';
                                                            } elseif($row['PaymentStatus'] == 'Completed') {
                                                                echo '<span class="status-badge bg-success">Payment Complete</span>';
                                                            } else {
                                                                echo '<span class="status-badge bg-success">Accepted</span>';
                                                            }
                                                        } elseif($status == 'Rejected') {
                                                            echo '<span class="status-badge bg-danger">Rejected</span>';
                                                            if(isset($row['RejectReason'])) {
                                                                echo '<div class="text-danger small">' . $row['RejectReason'] . '</div>';
                                                            }
                                                        } else {
                                                            echo '<span class="status-badge bg-secondary">' . $status . '</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <?php if($row['Status'] == 'Accepted' && $row['CourierID']): ?>
                                                            <?php
                                                            // Get courier reference number
                                                            $courier_query = mysqli_query($con, "SELECT RefNumber FROM tblcourier WHERE ID='{$row['CourierID']}'");
                                                            $courier = mysqli_fetch_array($courier_query);
                                                            if($courier) {
                                                                echo '<span class="request-badge">' . $courier['RefNumber'] . '</span>';
                                                                echo '<div class="text-success small">✓ Reference Number Generated</div>';
                                                            } else {
                                                                echo '<span class="text-muted">Processing...</span>';
                                                            }
                                                            ?>
                                                        <?php else: ?>
                                                            <span class="text-muted">Pending...</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="px-4 py-3 text-center">
                                                        <?php if($row['Status'] == 'Accepted' && $row['CourierID']): ?>
                                                            <?php
                                                            $courier_query = mysqli_query($con, "SELECT RefNumber FROM tblcourier WHERE ID='{$row['CourierID']}'");
                                                            $courier = mysqli_fetch_array($courier_query);
                                                            if($courier) {
                                                                echo '<a href="track.php?ref=' . $courier['RefNumber'] . '" class="btn btn-primary action-btn">';
                                                                echo '<i class="fas fa-search me-1"></i> Track';
                                                                echo '</a>';
                                                            }
                                                            ?>
                                                        <?php elseif($row['Status'] == 'Accepted' && $row['PaymentStatus'] == 'Pending'): ?>
                                                            <a href="payment.php" class="btn btn-warning action-btn">
                                                                <i class="fas fa-credit-card me-1"></i> Pay Now
                                                            </a>
                                                        <?php elseif($row['Status'] == 'Requested'): ?>
                                                            <span class="text-muted small">Waiting for staff approval</span>
                                                        <?php elseif($row['Status'] == 'Rejected'): ?>
                                                            <button class="btn btn-outline-danger action-btn" disabled>
                                                                <i class="fas fa-times me-1"></i> Rejected
                                                            </button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-inbox text-muted"></i>
                                <h4 class="mt-3 text-muted">No Courier Requests</h4>
                                <p class="text-muted">You haven't made any courier requests yet.</p>
                                <a href="createcourier.php" class="btn btn-primary action-btn">
                                    <i class="fas fa-plus me-2"></i> Make Your First Request
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4 text-center">
                            <a href="createcourier.php" class="btn btn-primary action-btn me-2">
                                <i class="fas fa-plus me-2"></i> New Courier Request
                            </a>
                            <a href="clientdashboard.php" class="btn btn-secondary action-btn">
                                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 