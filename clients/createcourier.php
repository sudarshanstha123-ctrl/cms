<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['clientid'])) {
  header("Location: clientlogin.php");
  exit();
}

if (isset($_POST['submit'])) {
    // Generate request number
    $requestNumber = 'CRQ' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    $clientId = $_SESSION['clientid'];
    $clientName = $_SESSION['clientname'];
    $clientPhone = $_SESSION['clientPhone'];
    $clientEmail = $_SESSION['clientEmail'];
    
    $senderBranch = $_POST['SenderBranch'];
    $senderName = $_POST['SenderName'];
    $senderContact = $_POST['SenderContactnumber'];
    $senderAddress = $_POST['SenderAddress'];
    $senderCity = $_POST['SenderCity'];
    $senderState = $_POST['SenderState'];
    $senderPincode = $_POST['SenderPincode'];
    $senderCountry = $_POST['SenderCountry'];

    $recipientName = $_POST['RecipientName'];
    $recipientContact = $_POST['RecipientContactnumber'];
    $recipientAddress = $_POST['RecipientAddress'];
    $recipientCity = $_POST['RecipientCity'];
    $recipientState = $_POST['RecipientState'];
    $recipientPincode = $_POST['RecipientPincode'];
    $recipientCountry = $_POST['RecipientCountry'];

    $description = $_POST['CourierDes'];
    $weight = $_POST['ParcelWeight'];
    $len = $_POST['ParcelDimensionlen'];
    $width = $_POST['ParcelDimensionwidth'];
    $height = $_POST['ParcelDimensionheight'];

    $status = 'Requested';
    $requestDate = date('Y-m-d H:i:s');

    // Debug: Let's see what we're trying to insert
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;'>";
    echo "<h4>Debug Information:</h4>";
    echo "<p><strong>Request Number:</strong> $requestNumber</p>";
    echo "<p><strong>Client ID:</strong> $clientId</p>";
    echo "<p><strong>Branch:</strong> $senderBranch</p>";
    echo "<p><strong>Sender:</strong> $senderName ($senderContact)</p>";
    echo "<p><strong>Recipient:</strong> $recipientName ($recipientContact)</p>";
    echo "<p><strong>Status:</strong> $status</p>";
    echo "<p><strong>Date:</strong> $requestDate</p>";
    echo "</div>";

    $query = mysqli_query($con, "INSERT INTO tblcourier_request (
        RequestNumber, ClientID, ClientName, ClientPhone, ClientEmail,
        SenderBranch, SenderName, SenderContactnumber, SenderAddress, SenderCity, SenderState, SenderPincode, SenderCountry,
        RecipientName, RecipientContactnumber, RecipientAddress, RecipientCity, RecipientState, RecipientPincode, RecipientCountry,
        CourierDes, ParcelWeight, ParcelDimensionlen, ParcelDimensionwidth, ParcelDimensionheight, Status, RequestDate
    ) VALUES (
        '$requestNumber', '$clientId', '$clientName', '$clientPhone', '$clientEmail',
        '$senderBranch', '$senderName', '$senderContact', '$senderAddress', '$senderCity', '$senderState', '$senderPincode', '$senderCountry',
        '$recipientName', '$recipientContact', '$recipientAddress', '$recipientCity', '$recipientState', '$recipientPincode', '$recipientCountry',
        '$description', '$weight', '$len', '$width', '$height', '$status', '$requestDate'
    )");

    if ($query) {
        echo "<div style='background: #d4edda; padding: 10px; margin: 10px; border: 1px solid #c3e6cb; color: #155724;'>";
        echo "<h4>✅ Success!</h4>";
        echo "<p>Courier request submitted successfully.</p>";
        echo "<p>Request Number: <strong>$requestNumber</strong></p>";
        echo "<p>Branch: $senderBranch</p>";
        echo "</div>";
        
        // Let's verify it was actually inserted
        $verify = mysqli_query($con, "SELECT * FROM tblcourier_request WHERE RequestNumber='$requestNumber'");
        if(mysqli_num_rows($verify) > 0) {
            echo "<div style='background: #d1ecf1; padding: 10px; margin: 10px; border: 1px solid #bee5eb; color: #0c5460;'>";
            echo "<h4>✅ Verification Successful</h4>";
            echo "<p>Request found in database!</p>";
            echo "</div>";
        } else {
            echo "<div style='background: #f8d7da; padding: 10px; margin: 10px; border: 1px solid #f5c6cb; color: #721c24;'>";
            echo "<h4>❌ Verification Failed</h4>";
            echo "<p>Request not found in database!</p>";
            echo "</div>";
        }
        
        echo "<script>alert('Courier Request Submitted Successfully! Your request number is: $requestNumber'); window.location='clientdashboard.php';</script>";
    } else {
        echo "<div style='background: #f8d7da; padding: 10px; margin: 10px; border: 1px solid #f5c6cb; color: #721c24;'>";
        echo "<h4>❌ Database Error</h4>";
        echo "<p>Error: " . mysqli_error($con) . "</p>";
        echo "</div>";
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}

// Get available branches
$branches = mysqli_query($con, "SELECT DISTINCT BranchName FROM tblbranch ORDER BY BranchName");
?>

<?php include_once('includes/header.php'); ?>

<style>
.create-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.create-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.create-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px 20px 0 0;
    padding: 2rem;
    text-align: center;
}

.form-section {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.form-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.section-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
}

.section-header i {
    margin-right: 0.75rem;
    font-size: 1.2rem;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
}

.form-select {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-alert {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    border: none;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.submit-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.submit-btn {
    border-radius: 50px;
    padding: 1rem 3rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    font-size: 1.1rem;
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
}

.back-btn {
    border-radius: 50px;
    padding: 1rem 2rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.back-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.required-field::after {
    content: " *";
    color: #dc3545;
    font-weight: bold;
}
</style>

<div class="create-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="create-card">
                    <div class="create-header">
                        <h2 class="text-white mb-0">
                            <i class="fas fa-box me-3"></i> Request Courier Pickup
                        </h2>
                        <p class="text-white-50 mt-2 mb-0">Fill in the details below to request a courier pickup</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <form method="POST">
                            <!-- Sender Details Section -->
                            <div class="form-section">
                                <div class="section-header">
                                    <i class="fas fa-user"></i>
                                    Sender Details
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Select Branch</label>
                                            <select name="SenderBranch" class="form-select" required>
                                                <option value="">Choose Branch</option>
                                                <?php while($branch = mysqli_fetch_array($branches)) { ?>
                                                    <option value="<?= $branch['BranchName'] ?>"><?= $branch['BranchName'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Sender Name</label>
                                            <input type="text" name="SenderName" class="form-control" value="<?= $_SESSION['clientname'] ?>" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Contact Number</label>
                                            <input type="text" name="SenderContactnumber" class="form-control" value="<?= $_SESSION['clientPhone'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Country</label>
                                            <input type="text" name="SenderCountry" class="form-control" value="Nepal" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Complete Address</label>
                                    <textarea name="SenderAddress" class="form-control" rows="3" placeholder="Enter your complete address" required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label required-field">City</label>
                                            <input type="text" name="SenderCity" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label required-field">State</label>
                                            <input type="text" name="SenderState" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Pincode</label>
                                            <input type="text" name="SenderPincode" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recipient Details Section -->
                            <div class="form-section">
                                <div class="section-header">
                                    <i class="fas fa-user-friends"></i>
                                    Recipient Details
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Recipient Name</label>
                                            <input type="text" name="RecipientName" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Contact Number</label>
                                            <input type="text" name="RecipientContactnumber" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Complete Address</label>
                                    <textarea name="RecipientAddress" class="form-control" rows="3" placeholder="Enter recipient's complete address" required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label required-field">City</label>
                                            <input type="text" name="RecipientCity" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label required-field">State</label>
                                            <input type="text" name="RecipientState" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Pincode</label>
                                            <input type="text" name="RecipientPincode" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Country</label>
                                            <input type="text" name="RecipientCountry" class="form-control" value="Nepal" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Parcel Information Section -->
                            <div class="form-section">
                                <div class="section-header">
                                    <i class="fas fa-box-open"></i>
                                    Parcel Information
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Parcel Description</label>
                                    <textarea name="CourierDes" class="form-control" rows="3" placeholder="Describe what's inside the parcel" required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Weight (kg)</label>
                                            <input type="number" name="ParcelWeight" class="form-control" step="0.1" min="0.1" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Length (cm)</label>
                                            <input type="number" name="ParcelDimensionlen" class="form-control" min="1" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Width (cm)</label>
                                            <input type="number" name="ParcelDimensionwidth" class="form-control" min="1" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Height (cm)</label>
                                            <input type="number" name="ParcelDimensionheight" class="form-control" min="1" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Information Alert -->
                            <div class="info-alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle me-3" style="font-size: 1.5rem; color: #667eea;"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Important Information</h6>
                                        <p class="mb-0">Your courier request will be reviewed by branch staff. You'll receive a request number immediately and a courier reference number once approved.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Section -->
                            <div class="submit-section">
                                <button type="submit" name="submit" class="btn btn-light submit-btn me-3">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Request
                                </button>
                                <a href="clientdashboard.php" class="btn btn-outline-light back-btn">
                                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                </a>
                            </div>
                        </form>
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
