<?php
session_start();
include('includes/dbconnection.php');

if (!isset($_SESSION['cmsaid'])) {
    header("Location: index.php");
    exit();
}

$success_message = '';
$error_message = '';

// Handle status update and response
if (isset($_POST['update_complaint'])) {
    $complaintId = mysqli_real_escape_string($con, $_POST['complaint_id']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $response = mysqli_real_escape_string($con, $_POST['admin_response']);
    $currentDate = date('Y-m-d H:i:s');
    
    $query = mysqli_query($con, "UPDATE tblcomplains SET 
        Status = '$status', 
        Remark = '$response', 
        UpdationDate = '$currentDate' 
        WHERE ID = '$complaintId'");
    
    if ($query) {
        $success_message = "Complaint updated successfully!";
    } else {
        $error_message = "Error updating complaint. Please try again.";
    }
}

// Get all complaints with filtering
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$where_clause = '';
if ($filter_status) {
    $where_clause = "WHERE Status = '$filter_status'";
}

$complaints = mysqli_query($con, "SELECT * FROM tblcomplains $where_clause ORDER BY CompDate DESC");

// Get statistics
$total_complaints = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as count FROM tblcomplains"))['count'];
$open_complaints = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as count FROM tblcomplains WHERE Status='Open'"))['count'];
$closed_complaints = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as count FROM tblcomplains WHERE Status='Closed'"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints - Admin Dashboard</title>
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
        
        .filters-section {
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        
        .complaints-table {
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
        
        .status-open {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-closed {
            background: #d4edda;
            color: #155724;
        }
        
        .btn-respond {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.8rem;
        }
        
        .btn-respond:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
            color: white;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header Section -->
        <div class="header-section">
            <h1><i class="fas fa-headset me-3"></i>Manage Complaints</h1>
            <p>View and respond to client complaints</p>
        </div>

        <!-- Statistics Section -->
        <div class="stats-section">
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number"><?= $total_complaints ?></div>
                        <div class="stat-label">Total Complaints</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number"><?= $open_complaints ?></div>
                        <div class="stat-label">Open</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number"><?= $closed_complaints ?></div>
                        <div class="stat-label">Closed</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Filter by Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Open" <?= $filter_status == 'Open' ? 'selected' : '' ?>>Open</option>
                        <option value="Closed" <?= $filter_status == 'Closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <a href="complaints.php" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Success/Error Messages -->
        <?php if($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Complaints Table -->
        <div class="complaints-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-header">
                        <tr>
                            <th>Ticket Number</th>
                            <th>Tracking Number</th>
                            <th>Nature of Complaint</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($complaints) > 0): ?>
                            <?php while($complaint = mysqli_fetch_array($complaints)): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary"><?= $complaint['TicketNumber'] ?></span>
                                    </td>
                                    <td>
                                        <?php if($complaint['TrackingNumber']): ?>
                                            <span class="badge bg-info"><?= $complaint['TrackingNumber'] ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $complaint['NatureofComplain'] ?></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?= $complaint['IssuesDesc'] ?>">
                                            <?= $complaint['IssuesDesc'] ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = $complaint['Status'] == 'Open' ? 'status-open' : 'status-closed';
                                        ?>
                                        <span class="status-badge <?= $statusClass ?>"><?= $complaint['Status'] ?></span>
                                    </td>
                                    <td>
                                        <small><?= date('d M Y', strtotime($complaint['CompDate'])) ?></small>
                                    </td>
                                    <td>
                                        <button class="btn btn-respond" data-bs-toggle="modal" data-bs-target="#complaintModal" 
                                                data-complaint='<?= json_encode($complaint) ?>'>
                                            <i class="fas fa-reply me-1"></i>Respond
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="mt-3 text-muted">No Complaints Found</h5>
                                    <p class="text-muted">No complaints match your current filters.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Complaint Response Modal -->
    <div class="modal fade" id="complaintModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-reply me-2"></i>Respond to Complaint
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <input type="hidden" name="complaint_id" id="complaint_id">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Ticket Number</label>
                                <input type="text" class="form-control" id="modal_ticket_number" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tracking Number</label>
                                <input type="text" class="form-control" id="modal_tracking_number" readonly>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nature of Complaint</label>
                            <input type="text" class="form-control" id="modal_nature_complaint" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="modal_description" rows="4" readonly></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Open">Open</option>
                                    <option value="Closed">Closed</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Submission Date</label>
                                <input type="text" class="form-control" id="modal_comp_date" readonly>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Admin Response</label>
                            <textarea name="admin_response" class="form-control" rows="4" 
                                      placeholder="Enter your response to the client..." required></textarea>
                        </div>
                        
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update_complaint" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Send Response
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Populate modal with complaint data
        document.addEventListener('DOMContentLoaded', function() {
            const complaintModal = document.getElementById('complaintModal');
            complaintModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const complaintData = JSON.parse(button.getAttribute('data-complaint'));
                
                document.getElementById('complaint_id').value = complaintData.ID;
                document.getElementById('modal_ticket_number').value = complaintData.TicketNumber;
                document.getElementById('modal_tracking_number').value = complaintData.TrackingNumber || 'N/A';
                document.getElementById('modal_nature_complaint').value = complaintData.NatureofComplain;
                document.getElementById('modal_description').value = complaintData.IssuesDesc;
                document.getElementById('modal_comp_date').value = complaintData.CompDate;
                
                // Set current status
                document.querySelector('select[name="status"]').value = complaintData.Status;
                
                // Set current response if exists
                if (complaintData.Remark) {
                    document.querySelector('textarea[name="admin_response"]').value = complaintData.Remark;
                }
            });
        });
    </script>
</body>
</html> 