<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church Expenses Tracker And Budgeting System</title>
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
    <li><a href="expenses.php" class="nav-link"><i class="fas fa-credit-card me-2"></i> Expenses</a></li>
    <li><a href="budget.php" class="nav-link active"><i class="fas fa-chart-bar me-2"></i> Budget</a></li>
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
        <h1><i class="fas fa-budget"></i> Budget Management</h1>
    </div>

    <div class="dashboard-content">
        <div class="form-section card-custom">
            <h5 class="card-title"><i class="fas fa-plus-circle"></i> Add New Budget</h5>
            
            <form id="budget-frm" class="mb-0">
                <div class="row g-3">
                    <div class="col-md-5 budget-main-field">
                        <label for="category_name" class="form-label">Category</label>
                        <input type="text" id="category_name" class="form-control" placeholder="Enter category name" required>
                    </div>
                    <div class="col-md-3 budget-main-field">
                        <label for="allocated_amount" class="form-label">Allocated Amount (₱)</label>
                        <input type="number" id="allocated_amount" class="form-control" step="0.01" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Period Type</label>
                        <div class="date-mode-toggle">
                            <button type="button" class="mode-btn active" data-mode="monthly">
                                <i class="fas fa-calendar-alt"></i> Monthly
                            </button>
                            <button type="button" class="mode-btn" data-mode="range">
                                <i class="fas fa-calendar-alt"></i> Date Range
                            </button>
                        </div>
                    </div>

                    <div id="monthly-section" class="date-section active col-12">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="budget_month" class="form-label">Select Month</label>
                                <input type="month" id="budget_month" class="form-control" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save"></i> Add Budget
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="range-section" class="date-section col-12">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" id="start_date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" id="end_date" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save"></i> Add Budget
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="budget-table-container card-custom">
            <h5 class="card-title"><i class="fas fa-table"></i> Budget Overview</h5>
            <div style="overflow-x: auto;">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Period</th>
                            <th>Allocated</th>
                            <th>Spent</th>
                            <th>Remaining</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tbl_budget">
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-spinner fa-spin"></i> Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Budget</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editBudgetForm">
                    <input type="hidden" id="edit_id">

                    <div class="mb-3">
                        <label for="edit_amount" class="form-label">Allocated Amount (₱)</label>
                        <input type="number" id="edit_amount" class="form-control" step="0.01" required>
                    </div>

                    <div class="mb-3" id="edit-monthly-section">
                        <label for="edit_month" class="form-label">Month</label>
                        <input type="month" id="edit_month" class="form-control" required>
                    </div>

                    <div id="edit-range-section" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_start" class="form-label">Start Date</label>
                                <input type="date" id="edit_start" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_end" class="form-label">End Date</label>
                                <input type="date" id="edit_end" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Update
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-trash"></i> Delete Budget</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 2rem; margin-bottom: 15px;"></i>
                <p>Are you sure you want to delete this budget?</p>
                <input type="hidden" id="delete_id">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<script src="js/jquery.js"></script>
<script src="js/budget.js?v=<?php echo filemtime(__DIR__ . '/js/budget.js'); ?>"></script>


