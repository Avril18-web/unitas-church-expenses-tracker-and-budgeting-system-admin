<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Reports - Church Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-system.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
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
        <li><a href="budget.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i> Budget</a></li>
        <li><a href="reports.php" class="nav-link active"><i class="fas fa-file-alt me-2"></i> Reports</a></li>
    </ul>

    <div class="sidebar-user">
        <a href="#" class="signout-btn">
            <strong>Sign out</strong>
        </a>
    </div>
</div>

<div id="main-content">
    <div class="page-header">
        <i class="fas fa-file-invoice-dollar"></i>
        <h1>Financial Reports</h1>
    </div>

    <div class="filter-section">
        <h5><i class="fas fa-filter"></i> Filter Report</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="startDate" class="form-label">Start Date</label>
                <input type="date" id="startDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="endDate" class="form-label">End Date</label>
                <input type="date" id="endDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="reportCategory" class="form-label">Category</label>
                <select id="reportCategory" class="form-select">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100" id="btnFilterReports">
                    <i class="fas fa-search me-2"></i> Generate
                </button>
            </div>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card income">
            <div class="icon"><i class="fas fa-arrow-up"></i></div>
            <h6>Total Income</h6>
            <p class="value" id="summaryIncome">₱0.00</p>
        </div>
        <div class="summary-card expenses">
            <div class="icon"><i class="fas fa-arrow-down"></i></div>
            <h6>Total Expenses</h6>
            <p class="value" id="summaryExpenses">₱0.00</p>
        </div>
        <div class="summary-card net">
            <div class="icon"><i class="fas fa-balance-scale"></i></div>
            <h6>Net Balance</h6>
            <p class="value" id="summaryNet">₱0.00</p>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-container">
            <h5><i class="fas fa-chart-pie"></i> Expense Distribution</h5>
            <div class="chart-wrapper">
                <canvas id="reportChart"></canvas>
            </div>
        </div>

        <div class="chart-container">
            <h5><i class="fas fa-chart-bar"></i> Income by Category</h5>
            <div class="chart-wrapper">
                <canvas id="reportIncomeChart"></canvas>
            </div>
        </div>
    </div>

</div>

</body>
</html>

<script src="js/jquery.js"></script>
<script src="js/reports.js"></script>
