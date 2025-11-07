<?php require 'php/auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Expense Tracker - Dashboard</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
    <link rel="stylesheet" href="css/style.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php"
          ><i class="fas fa-indian-rupee-sign"></i> ExpenseTracker</a
        >
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="dashboard.php">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="expenses.php">Expenses</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="categories.php">Categories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Logout</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-4"> <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard</h2>
        <a href="expenses.php" class="btn btn-primary">
      <i class="fas fa-plus"></i> Add Expense
    </a>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <div class="card text-white bg-primary dashboard-card">
            <div class="card-body">
              <h5 class="card-title">Total Spent (This Month)</h5>
              <p class="card-text fs-4" id="totalMonth">₹0.00</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="card text-dark bg-warning dashboard-card">
            <div class="card-body">
              <h5 class="card-title">Expenses (This Week)</h5>
              <p class="card-text fs-4" id="totalWeek">₹0.00</p>
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-header">
          <h4>Recent Transactions</h4>
        </div>
        <div class="card-body">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Description</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody id="recentTransactionsTableBody">
              </tbody>
          </table>
        </div>
      </div>
    
      <div class="card mt-4">
        <div class="card-header">
          <h4>Spending This Month by Category</h4>
        </div>
        <div class="card-body">
          <div style="width: 100%; max-width: 450px; margin: auto;">
            <canvas id="categoryChart"></canvas>
          </div>
        </div>
      </div>

    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>