<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/admin-system.css">
</head>
<body>
    <div id="sidebar" class="d-flex flex-column">
        <div class="brand brand-long">
             <i class="fas fa-church"></i> Church Expenses Tracker And Budgeting System
        </div>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="index.php" class="nav-link"><i class="fas fa-chart-pie me-2"></i> Dashboard</a></li>
            <li><a href="income.php" class="nav-link"><i class="fas fa-money-bill-wave me-2"></i> Income</a></li>
            <li><a href="expenses.php" class="nav-link active"><i class="fas fa-credit-card me-2"></i> Expenses</a></li>
            <li><a href="budget.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i> Budget</a></li>
            <li><a href="reports.php" class="nav-link"><i class="fas fa-file-alt me-2"></i> Reports</a></li>
        </ul>

        <div class="sidebar-user">
            <a href="#" class="signout-btn">
                <strong>Sign out</strong>
            </a>
        </div>
    </div>

    <div id="main-content">
        <div class="page-header">
            <i class="fas fa-credit-card"></i>
            <h1>Expense Requests</h1>
        </div>

        <div class="add-expense-form">
            <h5 class="card-title"><i class="fas fa-plus-circle"></i> Submit New Expense Request</h5>
            <form id="expense-request-frm" class="row g-3">
                <div class="col-md-4">
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="amount" class="form-label">Amount (₱)</label>
                    <input type="number" id="amount" class="form-control" placeholder="0.00" step="0.01" required>
                </div>
                <div class="col-md-3">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" id="description" class="form-control" placeholder="Enter description" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i> Submit
                    </button>
                </div>
            </form>
        </div>

        <div class="card-custom">
            <h5 class="card-title"><i class="fas fa-list"></i> Requests</h5>
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Date Requested</th>
                            <th>Approved Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tbl_requests">
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-ban"></i> Reject Request</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="reject_id">
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label">Reason for Rejection</label>
                        <textarea id="reject_reason" class="form-control" rows="4" placeholder="Enter rejection reason" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="btnConfirmReject" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i> Confirm Reject
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="undoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-undo"></i> Confirm Undo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to undo this action? This will revert the request to <strong>Pending</strong> status.</p>
                    <input type="hidden" id="undo_request_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="btnConfirmUndo" class="btn btn-warning">
                        <i class="fas fa-undo me-2"></i> Yes, Undo
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

<script src="js/jquery.js"></script>
<script src="js/expenses.js"></script>
