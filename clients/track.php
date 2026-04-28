<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['clientid'])) {
    header("Location: clientlogin.php");
    exit();
}
?>

<?php include_once('includes/header.php'); ?>

<style>
.track-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.track-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.track-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px 20px 0 0;
    padding: 2rem;
    text-align: center;
}

.search-section {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.search-input {
    border: none;
    border-radius: 50px;
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.search-input:focus {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.search-btn {
    border-radius: 50px;
    padding: 1rem 2rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.info-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.info-header {
    border-radius: 15px 15px 0 0;
    padding: 1.5rem;
    font-weight: 600;
}

.timeline {
    position: relative;
    padding-left: 40px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: 3px solid #667eea;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    font-size: 1.2rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    z-index: 2;
}

.timeline-content {
    padding: 1.5rem;
    border-left: 4px solid #667eea;
}

.timeline-item:last-child .timeline-marker {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

.map-container {
    border-radius: 15px;
    overflow: hidden;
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

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.parcel-details {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    border-radius: 10px;
    padding: 1rem;
    margin: 0.5rem 0;
}

.recipient-info {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    border-radius: 10px;
    padding: 1rem;
    margin: 0.5rem 0;
}
</style>

<div class="track-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="track-card">
                    <div class="track-header">
                        <h2 class="text-white mb-0">
                            <i class="fas fa-search-location me-3"></i> Track Your Courier
                        </h2>
                        <p class="text-white-50 mt-2 mb-0">Enter your tracking number to get real-time updates</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <!-- Search Form -->
                        <div class="search-section">
                            <form method="GET" class="d-flex align-items-center">
                                <div class="flex-grow-1 me-3">
                                    <input type="text" name="trackingid" class="form-control search-input" 
                                           placeholder="Enter Tracking Number (e.g., 693816106)" 
                                           value="<?= isset($_GET['trackingid']) ? htmlspecialchars($_GET['trackingid']) : '' ?>" required>
                                </div>
                                <button type="submit" class="btn btn-light search-btn">
                                    <i class="fas fa-search me-2"></i> Track Now
                                </button>
                            </form>
                        </div>

                        <?php
                        if (isset($_GET['trackingid'])) {
                            $trackingID = mysqli_real_escape_string($con, $_GET['trackingid']);
                            $courierQuery = mysqli_query($con, "SELECT * FROM tblcourier WHERE RefNumber='$trackingID'");

                            if ($courier = mysqli_fetch_assoc($courierQuery)) {
                                $courierId = $courier['ID'];
                                ?>
                                
                                <!-- Courier Details -->
                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <div class="info-card">
                                            <div class="info-header bg-success text-white">
                                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Courier Details</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <strong class="text-muted">Tracking Number:</strong><br>
                                                        <span class="status-badge bg-primary"><?= $trackingID ?></span>
                                                    </div>
                                                    <div class="col-6">
                                                        <strong class="text-muted">Status:</strong><br>
                                                        <?php
                                                        $status = $courier['Status'];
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
                                                        <span class="status-badge <?= $statusClass ?>"><?= $status ?></span>
                                                    </div>
                                                </div>
                                                <div class="recipient-info">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <strong>Recipient:</strong><br>
                                                            <span class="text-dark"><?= $courier['RecipientName'] ?></span>
                                                        </div>
                                                        <div class="col-6">
                                                            <strong>Contact:</strong><br>
                                                            <span class="text-dark"><?= $courier['RecipientContactnumber'] ?></span>
                                                        </div>
                                                    </div>
                                                    <hr class="my-2">
                                                    <div>
                                                        <strong>Delivery Address:</strong><br>
                                                        <span class="text-dark">
                                                            <?= $courier['RecipientAddress'] ?>, <?= $courier['RecipientCity'] ?>, 
                                                            <?= $courier['RecipientState'] ?> <?= $courier['RecipientPincode'] ?>, 
                                                            <?= $courier['RecipientCountry'] ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6">
                                        <div class="info-card">
                                            <div class="info-header bg-info text-white">
                                                <h5 class="mb-0"><i class="fas fa-box me-2"></i> Parcel Details</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="parcel-details">
                                                    <div class="row mb-2">
                                                        <div class="col-6">
                                                            <strong>Description:</strong><br>
                                                            <span class="text-dark"><?= $courier['CourierDes'] ?></span>
                                                        </div>
                                                        <div class="col-6">
                                                            <strong>Weight:</strong><br>
                                                            <span class="text-dark"><?= $courier['ParcelWeight'] ?> kg</span>
                                                        </div>
                                                    </div>
                                                    <hr class="my-2">
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <strong>Length:</strong><br>
                                                            <span class="text-dark"><?= $courier['ParcelDimensionlen'] ?> cm</span>
                                                        </div>
                                                        <div class="col-4">
                                                            <strong>Width:</strong><br>
                                                            <span class="text-dark"><?= $courier['ParcelDimensionwidth'] ?> cm</span>
                                                        </div>
                                                        <div class="col-4">
                                                            <strong>Height:</strong><br>
                                                            <span class="text-dark"><?= $courier['ParcelDimensionheight'] ?> cm</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tracking Timeline -->
                                <div class="info-card">
                                    <div class="info-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-route me-2"></i> Tracking Timeline</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $trackQuery = mysqli_query($con, "
                                            SELECT * FROM tblcouriertracking 
                                            WHERE CourierId = '$courierId' 
                                            ORDER BY StatusDate DESC
                                        ");
                                        
                                        if (mysqli_num_rows($trackQuery) > 0) {
                                            echo '<div class="timeline">';
                                            while ($track = mysqli_fetch_assoc($trackQuery)) {
                                                $status = $track['status'];
                                                $remark = $track['remark'];
                                                $time = date('d M Y, h:i A', strtotime($track['StatusDate']));
                                                
                                                $statusIcon = '';
                                                $statusColor = '';
                                                switch($status) {
                                                    case 'Courier Pickup': $statusIcon = 'fas fa-truck'; $statusColor = 'text-info'; break;
                                                    case 'Shipped': $statusIcon = 'fas fa-ship'; $statusColor = 'text-primary'; break;
                                                    case 'Intransit': $statusIcon = 'fas fa-plane'; $statusColor = 'text-warning'; break;
                                                    case 'Arrived at Destination': $statusIcon = 'fas fa-building'; $statusColor = 'text-info'; break;
                                                    case 'Out for Delivery': $statusIcon = 'fas fa-motorcycle'; $statusColor = 'text-warning'; break;
                                                    case 'Delivered': $statusIcon = 'fas fa-check-circle'; $statusColor = 'text-success'; break;
                                                    default: $statusIcon = 'fas fa-info-circle'; $statusColor = 'text-secondary';
                                                }
                                                ?>
                                                <div class="timeline-item">
                                                    <div class="timeline-marker <?= $statusColor ?>">
                                                        <i class="<?= $statusIcon ?>"></i>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <h6 class="mb-1 fw-bold"><?= $status ?></h6>
                                                        <p class="text-muted mb-1"><?= $remark ?></p>
                                                        <small class="text-muted"><i class="fas fa-clock me-1"></i><?= $time ?></small>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            echo '</div>';
                                        } else {
                                            echo '<div class="empty-state">';
                                            echo '<i class="fas fa-clock text-muted"></i>';
                                            echo '<h5 class="mt-3 text-muted">No tracking updates available yet</h5>';
                                            echo '<p class="text-muted">Tracking information will appear here once the courier is picked up.</p>';
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <!-- Map Section -->
                                <?php
                                $latestTrackQuery = mysqli_query($con, "
                                    SELECT * FROM tblcouriertracking 
                                    WHERE CourierId = '$courierId' AND Latitude IS NOT NULL AND Longitude IS NOT NULL 
                                    ORDER BY StatusDate DESC LIMIT 1
                                ");

                                if ($latestTrack = mysqli_fetch_assoc($latestTrackQuery)) {
                                    $lat = $latestTrack['Latitude'];
                                    $lng = $latestTrack['Longitude'];
                                    ?>
                                    <div class="info-card">
                                        <div class="info-header bg-success text-white">
                                            <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> Current Location</h5>
                                        </div>
                                        <div class="map-container">
                                            <div id="map" style="height: 400px; width: 100%;"></div>
                                        </div>
                                    </div>
                                    
                                    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                                    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
                                    <script>
                                        const map = L.map('map').setView([<?= $lat ?>, <?= $lng ?>], 13);
                                        
                                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                            maxZoom: 18,
                                            attribution: '© OpenStreetMap contributors'
                                        }).addTo(map);
                                        
                                        const marker = L.marker([<?= $lat ?>, <?= $lng ?>]).addTo(map);
                                        marker.bindPopup(
                                            `<b><?= $latestTrack['status'] ?></b><br><?= $latestTrack['remark'] ?><br><small><?= date('d M Y, h:i A', strtotime($latestTrack['StatusDate'])) ?></small>`
                                        ).openPopup();
                                    </script>
                                    <?php
                                }
                                ?>
                                
                                <?php
                            } else {
                                ?>
                                <div class="empty-state">
                                    <i class="fas fa-exclamation-triangle text-warning"></i>
                                    <h4 class="mt-3 text-warning">Tracking Number Not Found</h4>
                                    <p class="text-muted">No courier found with tracking number <strong><?= htmlspecialchars($trackingID) ?></strong>.</p>
                                    <p class="text-muted">Please check the tracking number and try again.</p>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <div class="empty-state">
                                <i class="fas fa-search text-primary"></i>
                                <h4 class="mt-3 text-primary">Track Your Courier</h4>
                                <p class="text-muted">Enter your tracking number above to see the current status and location of your courier.</p>
                            </div>
                            <?php
                        }
                        ?>
                        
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
