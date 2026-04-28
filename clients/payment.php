<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['clientid'])) {
    header("Location: clientlogin.php");
    exit();
}

$clientId = $_SESSION['clientid'];
$clientPhone = $_SESSION['clientPhone'];
$success_message = '';
$error_message = '';

// Handle payment submission
if (isset($_POST['process_payment'])) {
    $requestId = mysqli_real_escape_string($con, $_POST['request_id']);
    $paymentMethod = mysqli_real_escape_string($con, $_POST['payment_method']);
    
    // Get payment method specific details
    $paymentDetails = '';
    switch($paymentMethod) {
        case 'eSewa':
            $esewaPhone = mysqli_real_escape_string($con, $_POST['esewa_phone']);
            $esewaPin = mysqli_real_escape_string($con, $_POST['esewa_pin']);
            $paymentDetails = "eSewa Phone: $esewaPhone, PIN: ****";
            break;
        case 'Khalti':
            $khaltiId = mysqli_real_escape_string($con, $_POST['khalti_id']);
            $khaltiMpin = mysqli_real_escape_string($con, $_POST['khalti_mpin']);
            $paymentDetails = "Khalti ID: $khaltiId, MPIN: ****";
            break;
        case 'PayPal':
            $paypalEmail = mysqli_real_escape_string($con, $_POST['paypal_email']);
            $paypalPassword = mysqli_real_escape_string($con, $_POST['paypal_password']);
            $paymentDetails = "PayPal Email: $paypalEmail";
            break;
        case 'Bank Transfer':
            $accountNumber = mysqli_real_escape_string($con, $_POST['account_number']);
            $transactionRef = mysqli_real_escape_string($con, $_POST['transaction_ref']);
            $paymentDetails = "Account: $accountNumber, Ref: $transactionRef";
            break;
        case 'Credit Card':
        case 'Debit Card':
            $cardNumber = mysqli_real_escape_string($con, $_POST['card_number']);
            $expiryDate = mysqli_real_escape_string($con, $_POST['expiry_date']);
            $cvv = mysqli_real_escape_string($con, $_POST['cvv']);
            $paymentDetails = "Card: " . substr($cardNumber, -4) . ", Exp: $expiryDate";
            break;
    }
    
    // Generate payment ID
    $paymentId = 'PAY' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $transactionId = 'TXN' . date('Ymd') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
    $currentDate = date('Y-m-d H:i:s');
    
    // Get request details
    $requestQuery = mysqli_query($con, "SELECT * FROM tblcourier_request WHERE ID='$requestId' AND ClientPhone='$clientPhone'");
    $request = mysqli_fetch_array($requestQuery);
    
    if ($request && $request['Status'] == 'Accepted' && $request['PaymentStatus'] == 'Pending') {
        // Get the business account for this payment method
        $accountQuery = mysqli_query($con, "SELECT AccountID, AccountName FROM tblpayment_accounts WHERE PaymentMethod='$paymentMethod' AND Status='Active'");
        $account = mysqli_fetch_array($accountQuery);
        
        if ($account) {
            // Insert payment record
            $paymentQuery = mysqli_query($con, "INSERT INTO tblpayments (
                PaymentID, RequestID, RequestNumber, ClientID, ClientName, ClientPhone,
                Amount, PaymentMethod, PaymentStatus, TransactionID, PaymentDate, CreatedDate
            ) VALUES (
                '$paymentId', '$requestId', '{$request['RequestNumber']}', '$clientId', '{$request['ClientName']}', '$clientPhone',
                '{$request['Price']}', '$paymentMethod', 'Completed', '$transactionId', '$currentDate', '$currentDate'
            )");
            
            if ($paymentQuery) {
                // Credit the business account
                $creditAmount = $request['Price'];
                $creditTransactionId = 'TXN' . date('Ymd') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT) . 'CR';
                
                $creditQuery = mysqli_query($con, "INSERT INTO tblpayment_transactions (
                    TransactionID, PaymentID, AccountID, Amount, TransactionType, Description
                ) VALUES (
                    '$creditTransactionId', '$paymentId', '{$account['AccountID']}', '$creditAmount', 'Credit', 'Payment received from client for request {$request['RequestNumber']}'
                )");
                
                if ($creditQuery) {
                    // Update account balance
                    $balanceUpdateQuery = mysqli_query($con, "UPDATE tblpayment_accounts SET 
                        Balance = Balance + $creditAmount 
                        WHERE AccountID = '{$account['AccountID']}'");
                    
                    if ($balanceUpdateQuery) {
                        // Update request payment status
                        $updateQuery = mysqli_query($con, "UPDATE tblcourier_request SET 
                            PaymentStatus = 'Completed',
                            PaymentID = '$paymentId'
                            WHERE ID = '$requestId'");
                        
                        if ($updateQuery) {
                            $success_message = "Payment completed successfully via $paymentMethod! Transaction ID: $transactionId. Amount credited to {$account['AccountName']}.";
                        } else {
                            $error_message = "Payment processed but status update failed.";
                        }
                    } else {
                        $error_message = "Payment processed but account balance update failed.";
                    }
                } else {
                    $error_message = "Payment processed but transaction recording failed.";
                }
            } else {
                $error_message = "Error processing payment. Please try again.";
            }
        } else {
            $error_message = "Payment method account not found or inactive.";
        }
    } else {
        $error_message = "Invalid request or payment already completed.";
    }
}

// Get pending payments for this client
$pendingPayments = mysqli_query($con, "SELECT * FROM tblcourier_request 
    WHERE ClientPhone='$clientPhone' AND Status='Accepted' AND PaymentStatus='Pending' 
    ORDER BY RequestDate DESC");

// Get completed payments
$completedPayments = mysqli_query($con, "SELECT * FROM tblcourier_request 
    WHERE ClientPhone='$clientPhone' AND PaymentStatus='Completed' 
    ORDER BY RequestDate DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - CMS Courier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .payment-container {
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
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            animation: fadeInUp 1s ease-out;
        }
        
        .header-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        .content-section {
            padding: 40px;
            background: white;
        }
        
        .payment-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border: none;
        }
        
        .payment-form {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-pay {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
            color: white;
        }
        
        .payment-method-esewa {
            background: linear-gradient(45deg, #00a651, #008f45);
        }
        
        .payment-method-khalti {
            background: linear-gradient(45deg, #5c2d91, #4a1f7a);
        }
        
        .payment-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #2196f3;
        }
        
        .amount-display {
            font-size: 2rem;
            font-weight: 700;
            color: #28a745;
            text-align: center;
            margin: 20px 0;
        }
        
        .back-btn {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .payment-history {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .table-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            font-weight: 600;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .shape {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="floating-shapes">
                <div class="shape"></div>
                <div class="shape"></div>
            </div>
            <div class="header-content">
                <h1 class="header-title">
                    <i class="fas fa-credit-card me-3"></i>Payment Gateway
                </h1>
                <p class="header-subtitle">Complete payment for your accepted courier requests</p>
            </div>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <!-- Back Button -->
            <a href="clientdashboard.php" class="back-btn">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>

            <!-- Success/Error Messages -->
            <?php if($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Pending Payments -->
            <div class="payment-card">
                <h3 class="mb-4">
                    <i class="fas fa-clock me-2"></i>Pending Payments
                </h3>
                
                <?php if(mysqli_num_rows($pendingPayments) > 0): ?>
                    <?php while($payment = mysqli_fetch_array($pendingPayments)): ?>
                        <div class="payment-info">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5><strong>Request #<?= $payment['RequestNumber'] ?></strong></h5>
                                    <p class="mb-2">
                                        <strong>Recipient:</strong> <?= $payment['RecipientName'] ?><br>
                                        <strong>Parcel:</strong> <?= $payment['CourierDes'] ?><br>
                                        <strong>Weight:</strong> <?= $payment['ParcelWeight'] ?>kg
                                    </p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="amount-display">
                                        NPR <?= number_format($payment['Price'], 2) ?>
                                    </div>
                                    <button class="btn btn-pay" data-bs-toggle="modal" data-bs-target="#paymentModal" 
                                            data-payment='<?= json_encode($payment) ?>'>
                                        <i class="fas fa-credit-card me-2"></i>Pay Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-success">No Pending Payments</h5>
                        <p class="text-muted">All your payments are up to date!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment History -->
            <div class="payment-history">
                <div class="table-header">
                    <h3 class="mb-0">
                        <i class="fas fa-history me-2"></i>Payment History
                    </h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Request #</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($completedPayments) > 0): ?>
                                <?php while($payment = mysqli_fetch_array($completedPayments)): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary"><?= $payment['RequestNumber'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">NPR <?= number_format($payment['Price'], 2) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Completed</span>
                                        </td>
                                        <td>
                                            <small><?= date('d M Y', strtotime($payment['RequestDate'])) ?></small>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3 text-muted">No Payment History</h5>
                                        <p class="text-muted">You haven't made any payments yet.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-credit-card me-2"></i>Complete Payment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" id="paymentForm">
                        <input type="hidden" name="request_id" id="modal_request_id">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Request Number</label>
                                <input type="text" class="form-control" id="modal_request_number" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Amount</label>
                                <input type="text" class="form-control" id="modal_amount" readonly>
                            </div>
                        </div>
                        
                                                    <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" id="paymentMethod" required>
                                    <option value="">Select payment method</option>
                                    <option value="eSewa">eSewa</option>
                                    <option value="Khalti">Khalti</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="Debit Card">Debit Card</option>
                                    <option value="PayPal">PayPal</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>
                        
                        <!-- eSewa Payment Fields -->
                        <div id="esewaFields" class="payment-fields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">eSewa Phone Number</label>
                                    <input type="text" name="esewa_phone" class="form-control" 
                                           placeholder="98XXXXXXXX" maxlength="10">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">eSewa PIN</label>
                                    <input type="password" name="esewa_pin" class="form-control" 
                                           placeholder="Enter your eSewa PIN" maxlength="4">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Khalti Payment Fields -->
                        <div id="khaltiFields" class="payment-fields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Khalti ID</label>
                                    <input type="text" name="khalti_id" class="form-control" 
                                           placeholder="Enter your Khalti ID">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Khalti MPIN</label>
                                    <input type="password" name="khalti_mpin" class="form-control" 
                                           placeholder="Enter your Khalti MPIN" maxlength="4">
                                </div>
                            </div>
                        </div>
                        
                        <!-- PayPal Payment Fields -->
                        <div id="paypalFields" class="payment-fields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">PayPal Email</label>
                                    <input type="email" name="paypal_email" class="form-control" 
                                           placeholder="your-email@example.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">PayPal Password</label>
                                    <input type="password" name="paypal_password" class="form-control" 
                                           placeholder="Enter your PayPal password">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bank Transfer Fields -->
                        <div id="bankTransferFields" class="payment-fields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" name="account_number" class="form-control" 
                                           placeholder="Enter your account number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Transaction Reference</label>
                                    <input type="text" name="transaction_ref" class="form-control" 
                                           placeholder="Enter transaction reference">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Card Payment Fields -->
                        <div id="cardFields" class="payment-fields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Card Number</label>
                                    <input type="text" name="card_number" class="form-control" 
                                           placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" name="expiry_date" class="form-control" 
                                           placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">CVV</label>
                                    <input type="text" name="cvv" class="form-control" 
                                           placeholder="123" maxlength="4">
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Payment Methods:</strong> 
                            <ul class="mb-0 mt-2">
                                <li><strong>eSewa:</strong> Popular Nepali digital wallet - Enter your phone number and PIN</li>
                                <li><strong>Khalti:</strong> Leading digital payment platform - Enter your Khalti ID and MPIN</li>
                                <li><strong>PayPal:</strong> International payment platform - Enter your PayPal email and password</li>
                                <li><strong>Bank Transfer:</strong> Direct bank transfer - Enter account number and transaction reference</li>
                                <li><strong>Cards:</strong> Credit/Debit cards - Enter card number, expiry date, and CVV</li>
                            </ul>
                            <small class="text-muted mt-2 d-block">This is a test payment gateway. Use any valid details to proceed.</small>
                        </div>
                        
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="process_payment" class="btn btn-success">
                                <i class="fas fa-lock me-2"></i>Process Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Populate payment modal
        document.addEventListener('DOMContentLoaded', function() {
            const paymentModal = document.getElementById('paymentModal');
            paymentModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const paymentData = JSON.parse(button.getAttribute('data-payment'));
                
                document.getElementById('modal_request_id').value = paymentData.ID;
                document.getElementById('modal_request_number').value = paymentData.RequestNumber;
                document.getElementById('modal_amount').value = 'NPR ' + paymentData.Price;
            });
            
            // Handle payment method selection
            const paymentMethodSelect = document.getElementById('paymentMethod');
            if (paymentMethodSelect) {
                paymentMethodSelect.addEventListener('change', function() {
                    const selectedMethod = this.value;
                    
                    // Hide all payment fields first
                    document.querySelectorAll('.payment-fields').forEach(field => {
                        field.style.display = 'none';
                    });
                    
                    // Show relevant fields based on selection
                    if (selectedMethod === 'eSewa') {
                        document.getElementById('esewaFields').style.display = 'block';
                    } else if (selectedMethod === 'Khalti') {
                        document.getElementById('khaltiFields').style.display = 'block';
                    } else if (selectedMethod === 'PayPal') {
                        document.getElementById('paypalFields').style.display = 'block';
                    } else if (selectedMethod === 'Bank Transfer') {
                        document.getElementById('bankTransferFields').style.display = 'block';
                    } else if (selectedMethod === 'Credit Card' || selectedMethod === 'Debit Card') {
                        document.getElementById('cardFields').style.display = 'block';
                    }
                    
                    // Update required attributes
                    updateRequiredFields(selectedMethod);
                });
            }
            
            // Update required fields based on payment method
            function updateRequiredFields(method) {
                // Remove required from all payment fields
                document.querySelectorAll('.payment-fields input').forEach(input => {
                    input.removeAttribute('required');
                });
                
                // Add required to relevant fields
                if (method === 'eSewa') {
                    document.querySelector('input[name="esewa_phone"]').setAttribute('required', 'required');
                    document.querySelector('input[name="esewa_pin"]').setAttribute('required', 'required');
                } else if (method === 'Khalti') {
                    document.querySelector('input[name="khalti_id"]').setAttribute('required', 'required');
                    document.querySelector('input[name="khalti_mpin"]').setAttribute('required', 'required');
                } else if (method === 'PayPal') {
                    document.querySelector('input[name="paypal_email"]').setAttribute('required', 'required');
                    document.querySelector('input[name="paypal_password"]').setAttribute('required', 'required');
                } else if (method === 'Bank Transfer') {
                    document.querySelector('input[name="account_number"]').setAttribute('required', 'required');
                    document.querySelector('input[name="transaction_ref"]').setAttribute('required', 'required');
                } else if (method === 'Credit Card' || method === 'Debit Card') {
                    document.querySelector('input[name="card_number"]').setAttribute('required', 'required');
                    document.querySelector('input[name="expiry_date"]').setAttribute('required', 'required');
                    document.querySelector('input[name="cvv"]').setAttribute('required', 'required');
                }
            }
            
            // Format card number input
            const cardNumberInput = document.querySelector('input[name="card_number"]');
            if (cardNumberInput) {
                cardNumberInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
                    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                    e.target.value = formattedValue;
                });
            }
            
            // Format expiry date input
            const expiryInput = document.querySelector('input[name="expiry_date"]');
            if (expiryInput) {
                expiryInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length >= 2) {
                        value = value.slice(0, 2) + '/' + value.slice(2, 4);
                    }
                    e.target.value = value;
                });
            }
            
            // Format eSewa phone number
            const esewaPhoneInput = document.querySelector('input[name="esewa_phone"]');
            if (esewaPhoneInput) {
                esewaPhoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 10) {
                        value = value.slice(0, 10);
                    }
                    e.target.value = value;
                });
            }
            
            // Format eSewa PIN and Khalti MPIN
            const pinInputs = document.querySelectorAll('input[name="esewa_pin"], input[name="khalti_mpin"]');
            pinInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 4) {
                        value = value.slice(0, 4);
                    }
                    e.target.value = value;
                });
            });
        });
    </script>
</body>
</html> 