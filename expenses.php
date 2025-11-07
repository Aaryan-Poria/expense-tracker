<?php require 'php/auth_check.php'; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-t" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Expense Tracker - All Expenses</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
    <link rel="stylesheet" href="css/style.css" />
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
              <a class="nav-link" href="dashboard.php">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="expenses.php">Expenses</a>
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

    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Expenses</h2>
        <button
          class="btn btn-primary"
          data-bs-toggle="modal"
          data-bs-target="#addExpenseModal"
          id="addNewExpenseBtn"
        >
          <i class="fas fa-plus"></i> Add New Expense
        </button>
      </div>

      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title">Filters</h5>
          <form class="row g-3 align-items-end" id="filterForm">
            <div class="col-md-4">
              <label for="startDate" class="form-label">Start Date</label>
              <input type="date" class="form-control" id="startDate" />
            </div>
            <div class="col-md-4">
              <label for="endDate" class="form-label">End Date</label>
              <input type="date" class="form-control" id="endDate" />
            </div>
            <div class="col-md-2">
              <label for="filterCategory" class="form-label">Category</label>
              <select id="filterCategory" class="form-select" required>
                  <option value="" selected>Choose...</option>
                  </select>
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-secondary w-100">
                Filter
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h4>All Transactions</h4>
        </div>
        <div class="card-body">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Description</th>
                <th class="text-end">Amount</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
              <tbody id="expenseTableBody">
              </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="modal fade" id="addExpenseModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="expenseModalTitle">Add New Expense</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body">
            <form id="addExpenseForm">
              <div class="mb-3">
                <label for="expenseDate" class="form-label">Date</label>
                <input
                  type="date"
                  class="form-control"
                  id="expenseDate"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="expenseCategory" class="form-label">Category</label>
                <select id="expenseCategory" class="form-select" required>
                  <option value="" selected>Choose...</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="expenseDescription" class="form-label"
                  >Description</label
                >
                <input
                  type="text"
                  class="form-control"
                  id="expenseDescription"
                />
              </div>
              <div class="mb-3">
                <label for="expenseAmount" class="form-label">Amount (₹)</label>
                <input
                  type="number"
                  class="form-control"
                  id="expenseAmount"
                  step="0.01"
                  placeholder="0.00"
                  required
                />
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Close
            </button>
            <button type="button" class="btn btn-primary" id="saveExpenseBtn">
              Save Expense
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>
