<?php require 'php/auth_check.php'; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Expense Tracker - Manage Categories</title>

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
              <a class="nav-link" href="expenses.php">Expenses</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="categories.php">Categories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Logout</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-4">
      <h2 class="mb-4">Manage Categories</h2>

      <div class="row">
        <div class="col-md-5">
          <div class="card">
            <div class="card-header">
              <h4>Add New Category</h4>
            </div>
            <div class="card-body">
              <form id="addCategoryForm">
                <div class="mb-3">
                  <label for="categoryName" class="form-label"
                    >Category Name</label
                  >
                  <input
                    type="text"
                    class="form-control"
                    id="categoryName"
                    placeholder="e.g., Groceries"
                    required
                  />
                </div>
                <button type="submit" class="btn btn-primary w-100">
                  <i class="fas fa-plus"></i> Add Category
                </button>
              </form>
            </div>
          </div>
        </div>

        <div class="col-md-7">
          <div class="card">
            <div class="card-header">
              <h4>Existing Categories</h4>
            </div>
            <div class="card-body">
              <ul class="list-group" id="categoryList">
              </ul>
            </div>
          </div>
        </div>
        
      </div> </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>