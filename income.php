<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Income</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/admin-system.css">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

  <div id="sidebar" class="d-flex flex-column">
    <div class="brand brand-long">
       <i class="fas fa-church"></i> Church Expenses Tracker And Budgeting System
    </div>
    <ul class="nav nav-pills flex-column mb-auto">
      <li><a href="index.php" class="nav-link"><i class="fas fa-chart-pie me-2"></i> Dashboard</a></li>
      <li><a href="income.php" class="nav-link active"><i class="fas fa-money-bill-wave me-2"></i> Income</a></li>
      <li><a href="expenses.php" class="nav-link"><i class="fas fa-credit-card me-2"></i> Expenses</a></li>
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
      <i class="fas fa-money-bill-wave"></i>
      <h1>Income Management</h1>
    </div>

    <div class="add-income-form">
      <h5 class="card-title"><i class="fas fa-plus-circle"></i> Record Income</h5>
      <form id="income-frm" class="row g-3">
        <div class="col-md-3">
          <label for="category_id" class="form-label">Category</label>
          <select id="category_id" class="form-select" required>
            <option value="">Select Category</option>
          </select>
        </div>

        <div class="col-md-3">
          <label for="source" class="form-label">Source</label>
          <select id="source" class="form-select" required>
            <option value="">Select Source</option>
            <option value="Tithes">Tithes</option>
            <option value="Offerings">Offerings</option>
            <option value="Donations">Donations</option>
            <option value="Fundraising">Fundraising</option>
            <option value="Special Event">Special Event</option>
          </select>
        </div>

        <div class="col-md-2">
          <label for="amount" class="form-label">Amount (₱)</label>
          <input type="number" id="amount" class="form-control" placeholder="0.00" step="0.01" required>
        </div>

        <div class="col-md-2">
          <label for="date_received" class="form-label">Date</label>
          <input type="date" id="date_received" class="form-control" required>
        </div>

        <div class="col-md-2 d-flex align-items-end">
          <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-plus me-2"></i> Add Income
          </button>
        </div>
      </form>
    </div>

    <div class="card-custom">
      <h5 class="card-title"><i class="fas fa-list"></i> Income Records</h5>
      <div class="table-responsive">
        <table class="table table-custom table-hover mb-0">
          <thead>
            <tr>
              <th><input type="checkbox" id="selectAll"></th>
              <th>ID</th>
              <th>Category</th>
              <th>Source</th>
              <th>Amount</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tbl_income">
            <tr>
              <td colspan="7" class="text-center text-muted py-4">Loading...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Delete Income</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center">
            <p>Are you sure you want to delete this income record? This action cannot be undone.</p>
            <input type="hidden" id="txt_deleteID">
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-danger" id="btnConfirmDelete">
              <i class="fas fa-trash me-2"></i> Yes, Delete
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Income</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form id="editIncomeForm">
              <input type="hidden" id="txt_editID">
              <div class="mb-3">
                <label for="edit_category_id" class="form-label">Category</label>
                <select id="edit_category_id" class="form-select" required>
                  <option value="">Select Category</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="edit_source" class="form-label">Source</label>
                <select id="edit_source" class="form-select" required>
                  <option value="Tithes">Tithes</option>
                  <option value="Offerings">Offerings</option>
                  <option value="Donations">Donations</option>
                  <option value="Fundraising">Fundraising</option>
                  <option value="Special Event">Special Event</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="edit_amount" class="form-label">Amount (₱)</label>
                <input type="number" id="edit_amount" class="form-control" step="0.01" required>
              </div>
              <div class="mb-3">
                <label for="edit_date" class="form-label">Date</label>
                <input type="date" id="edit_date" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-save me-2"></i> Update Income
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>

</body>
</html>

<script src="js/jquery.js"></script>
<script src="js/income.js"></script>
