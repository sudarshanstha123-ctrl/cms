<?php
session_start();
include('includes/dbconnection.php');

// ✅ Check login session - only check for clientid like dashboard does
if (!isset($_SESSION['clientid'])) {
    header("Location: clientlogin.php");
    exit();
}

$clientId = $_SESSION['clientid'];
$clientPhone = isset($_SESSION['clientPhone']) ? $_SESSION['clientPhone'] : '';
$clientName = isset($_SESSION['clientname']) ? $_SESSION['clientname'] : 'User';
?>

<?php include_once('includes/header.php'); ?>

<style>
.history-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.history-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.history-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px 20px 0 0;
    padding: 2rem;
    text-align: center;
}

.client-info {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.history-table {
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

.tracking-badge {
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
</style>

<div class="history-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="history-card">
                    <div class="history-header">
                        <h2 class="text-white mb-0">
                            <i class="fas fa-history me-3"></i> Courier History
                        </h2>
                        <p class="text-white-50 mt-2 mb-0">View all your courier requests and their current status</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php if($clientPhone): ?>
                        <div class="client-info">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-1">
                                        <i class="fas fa-user me-2"></i><?= htmlspecialchars($clientName) ?>
                                    </h5>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-phone me-2"></i><?= htmlspecialchars($clientPhone) ?>
                                    </p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <span class="badge bg-primary fs-6">Active Client</span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="history-table">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-header">
                                        <tr>
                                            <th class="px-4 py-3">Tracking ID</th>
                                            <th class="px-4 py-3">Recipient</th>
                                            <th class="px-4 py-3">Parcel Details</th>
                                            <th class="px-4 py-3">Status</th>
                                            <th class="px-4 py-3">Created On</th>
                                            <th class="px-4 py-3 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if($clientPhone) {
                                            $query = mysqli_query($con, "SELECT * FROM tblcourier WHERE SenderContactnumber='$clientPhone' ORDER BY CourierDate DESC");
                                            if (mysqli_num_rows($query) > 0) {
                                                while ($row = mysqli_fetch_array($query)) {
                                                    $status = $row['Status'];
                                                    $statusClass = '';
                                                    switch($status) {
                                                        case 'Requested': $statusClass = 'bg-warning'; break;
                                                        case 'Courier Pickup': $statusClass = 'bg-info'; break;
                                                        case 'Shipped': $statusClass = 'bg-primary'; break;
                                                        case 'Intransit': $statusClass = 'bg-warning'; break;
                                                        case 'Arrived at Destination': $statusClass = 'bg-info'; break;
                                                        case 'Out for Delivery': $statusClass = 'bg-warning'; break;
                                                        case 'Delivered': $statusClass = 'bg-success'; break;
                                                        default: $statusClass = 'bg-secondary';
                                                    }
                                                    ?>
                                                    <tr class="table-row">
                                                        <td class="px-4 py-3">
                                                            <span class="tracking-badge"><?= $row['RefNumber'] ?></span>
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
                                                            <span class="status-badge <?= $statusClass ?>"><?= $status ?></span>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div>
                                                                <strong><?= date('d M Y', strtotime($row['CourierDate'])) ?></strong><br>
                                                                <small class="text-muted"><?= date('h:i A', strtotime($row['CourierDate'])) ?></small>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <a href="track.php?ref=<?= $row['RefNumber'] ?>" class="btn btn-primary action-btn">
                                                                <i class="fas fa-search me-1"></i> Track
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="6" class="empty-state">
                                                        <i class="fas fa-inbox text-muted"></i>
                                                        <h5 class="mt-3 text-muted">No Courier History Found</h5>
                                                        <p class="text-muted">You haven't made any courier requests yet.</p>
                                                        <a href="createcourier.php" class="btn btn-primary action-btn">
                                                            <i class="fas fa-plus me-2"></i> Make Your First Request
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="6" class="empty-state">
                                                    <i class="fas fa-exclamation-triangle text-warning"></i>
                                                    <h5 class="mt-3 text-warning">Phone Number Not Found</h5>
                                                    <p class="text-muted">Unable to retrieve courier history. Please contact support.</p>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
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
