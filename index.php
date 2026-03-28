<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church Expenses Tracker - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-system.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
</head>
<body id="admin-dashboard">

<div id="sidebar" class="d-flex flex-column">
  <div class="brand brand-long">
     <i class="fas fa-church"></i> Church Expenses Tracker And Budgeting System
  </div>

  <ul class="nav nav-pills flex-column mb-auto">
    <li><a href="index.php" class="nav-link active"><i class="fas fa-chart-pie me-2"></i> Dashboard</a></li>
    <li><a href="income.php" class="nav-link"><i class="fas fa-money-bill-wave me-2"></i> Income</a></li>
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
        <i class="fas fa-tachometer-alt"></i>
        <h1>Dashboard</h1>
    </div>

    <div class="dashboard-content">

        <!-- Summary Cards -->
        <div class="summary-grid">
        <div class="card-summary income">
            <div class="icon"><i class="fas fa-arrow-up" style="color: #27ae60;"></i></div>
            <h5>Total Income</h5>
            <h3 id="totalIncome">₱0.00</h3>
        </div>
        <div class="card-summary expenses">
            <div class="icon"><i class="fas fa-arrow-down" style="color: #e74c3c;"></i></div>
            <h5>Total Expenses</h5>
            <h3 id="totalExpenses">₱0.00</h3>
        </div>
        <div class="card-summary budget">
            <div class="icon"><i class="fas fa-chart-pie" style="color: #f39c12;"></i></div>
            <h5>Total Budget</h5>
            <h3 id="totalBudget">₱0.00</h3>
        </div>
    </div>

    <div class="dashboard-trend-row">
        <div class="chart-container chart-container-wide">
            <h5><i class="fas fa-chart-line"></i> Income vs Expenses Trend</h5>
            <div class="chart-wrapper chart-wrapper-short">
                <canvas id="incomeExpensesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="charts-grid dashboard-category-grid">
        <div class="chart-container">
            <h5><i class="fas fa-chart-doughnut"></i> Expenses by Category</h5>
            <div class="chart-wrapper">
                <canvas id="expensesCategoryChart"></canvas>
            </div>
        </div>

        <div class="chart-container">
            <h5><i class="fas fa-chart-pie"></i> Income by Category</h5>
            <div class="chart-wrapper">
                <canvas id="incomeCategoryChart"></canvas>
            </div>
        </div>
    </div>

    <div class="recent-requests-container">
        <h5><i class="fas fa-clock"></i> Recent Expense Requests</h5>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                    </tr>
                </thead>
                <tbody id="tblRecentRequests"></tbody>
            </table>
        </div>
    </div>
    </div>
</div>

</body>
</html>

<script src="js/jquery.js"></script>
<script src="js/admin_dashboard.js"></script>
