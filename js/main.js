"use strict";

document.addEventListener("DOMContentLoaded", function () {
  // --- Login Form Logic  ---
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
      event.preventDefault();

      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;

      const formData = {
        email: email,
        password: password,
      };

      fetch("php/login_process.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(formData),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            window.location.href = "dashboard.php";
          } else {
            alert(data.message);
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          alert("A network error occurred. Please try again.");
        });
    });
  }

  // --- Registration Form Logic  ---
  const registerForm = document.getElementById("registerForm");

  if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
      event.preventDefault();

      const username = document.getElementById("username").value;
      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;
      const confirm_password =
        document.getElementById("confirm_password").value;
      const errorDiv = document.getElementById("password-match-error");

      if (password !== confirm_password) {
        errorDiv.textContent = "Passwords do not match.";
        errorDiv.style.display = "block";
        return;
      } else {
        errorDiv.style.display = "none";
      }

      const formData = {
        username: username,
        email: email,
        password: password,
        confirm_password: confirm_password,
      };

      fetch("php/register_process.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(formData),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            alert(data.message);
            window.location.href = "login.php";
          } else {
            alert(data.message);
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          alert("A network error occurred. Please try again.");
        });
    });
  }

  // --- Expense Page Logic  ---
  const expenseTableBody = document.getElementById("expenseTableBody");
  const addExpenseModalEl = document.getElementById("addExpenseModal");

  if (expenseTableBody && addExpenseModalEl) {
    const addExpenseModal = new bootstrap.Modal(addExpenseModalEl);
    const modalTitle = document.getElementById("expenseModalTitle");
    const saveExpenseBtn = document.getElementById("saveExpenseBtn");
    const addExpenseForm = document.getElementById("addExpenseForm");
    const addNewExpenseBtn = document.getElementById("addNewExpenseBtn");
    const categorySelect = document.getElementById("expenseCategory");

    // ID of the expense we are editing
    let currentEditId = null;

    // --- DATA FUNCTIONS ---

    // Function to load categories into the modal
    const loadCategoriesForModal = () => {
      while (categorySelect.options.length > 1) {
        categorySelect.remove(1);
      }
      fetch("php/category_get.php")
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            data.categories.forEach((category) => {
              const option = document.createElement("option");
              option.value = category.name;
              option.textContent = category.name;
              categorySelect.appendChild(option);
            });
          }
        });
    };

    // --- New function to load categories into the filter dropdown ---
    const loadCategoriesForFilter = () => {
      const filterSelect = document.getElementById("filterCategory");

      // Clear old options but keep the first "All"
      while (filterSelect.options.length > 1) {
        filterSelect.remove(1);
      }

      fetch("php/category_get.php")
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            data.categories.forEach((category) => {
              const option = document.createElement("option");
              option.value = category.name;
              option.textContent = category.name;
              filterSelect.appendChild(option);
            });
          }
        });
    };

    // Function to render a single expense row in the table
    const renderExpenseRow = (expense) => {
      // Format date from YYYY-MM-DD to DD-MM-YYYY
      const date = new Date(expense.expense_date + "T00:00:00");
      const formattedDate = date
        .toLocaleDateString("en-IN", {
          day: "2-digit",
          month: "2-digit",
          year: "numeric",
        })
        .replace(/\//g, "-");

      const amount = parseFloat(expense.amount).toFixed(2);

      const newRow = document.createElement("tr");
      newRow.setAttribute("data-id", expense.id);
      newRow.innerHTML = `
        <td class="expense-date">${formattedDate}</td>
        <td class="expense-category">${expense.category_name}</td>
        <td class="expense-description">${expense.description}</td>
        <td class="text-end text-danger expense-amount" data-amount="${amount}">-₹${amount}</td>
        <td class="text-center">
            <button class="btn btn-warning btn-sm me-1 edit-btn"><i class="fas fa-pencil"></i></button>
            <button class="btn btn-danger btn-sm delete-btn"><i class="fas fa-trash"></i></button>
        </td>
      `;

      // Add event listeners to the new buttons
      newRow
        .querySelector(".edit-btn")
        .addEventListener("click", () => openEditModal(expense));
      newRow
        .querySelector(".delete-btn")
        .addEventListener("click", () => deleteExpense(expense.id));

      expenseTableBody.appendChild(newRow);
    };

    // Function to load all expenses from the DB (now with filters)
    const loadExpenses = (startDate = "", endDate = "", category = "") => {
      expenseTableBody.innerHTML = ""; // Clear the table first

      // Build the query string
      let url = "php/expense_get.php";
      const params = new URLSearchParams();
      if (startDate) params.append("startDate", startDate);
      if (endDate) params.append("endDate", endDate);
      if (category) params.append("category", category);

      const queryString = params.toString();
      if (queryString) {
        url += "?" + queryString;
      }

      fetch(url) // Fetch with the new URL
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            data.expenses.forEach(renderExpenseRow);
          } else {
            alert("Could not load expenses.");
          }
        });
    };

    // --- MODAL & FORM LOGIC ---

    // Function to open the modal for "Add New"
    addNewExpenseBtn.addEventListener("click", () => {
      currentEditId = null; // Ensure we are in "add" mode
      modalTitle.textContent = "Add New Expense";
      saveExpenseBtn.textContent = "Save Expense";
      addExpenseForm.reset();
      loadCategoriesForModal(); // Load fresh categories
      // Set today's date as default
      document.getElementById("expenseDate").value = new Date()
        .toISOString()
        .split("T")[0];
    });

    // Function to open the modal for "Edit"
    const openEditModal = (expense) => {
      currentEditId = expense.id; // Set the ID for saving
      modalTitle.textContent = "Edit Expense";
      saveExpenseBtn.textContent = "Update Expense";
      addExpenseForm.reset();
      loadCategoriesForModal(); // Load categories first

      // Set the form values
      document.getElementById("expenseDate").value = expense.expense_date;
      document.getElementById("expenseDescription").value = expense.description;
      document.getElementById("expenseAmount").value = expense.amount;

      // We must wait a tiny bit for the category fetch to finish
      // This is a simple way to handle it.
      setTimeout(() => {
        document.getElementById("expenseCategory").value =
          expense.category_name;
      }, 100);

      addExpenseModal.show();
    };

    // Function to SAVE (both Add and Edit)
    saveExpenseBtn.addEventListener("click", () => {
      const expenseData = {
        id: currentEditId, // Will be null if adding
        date: document.getElementById("expenseDate").value,
        category: document.getElementById("expenseCategory").value,
        description: document.getElementById("expenseDescription").value,
        amount: document.getElementById("expenseAmount").value,
      };

      if (!expenseData.date || !expenseData.category || !expenseData.amount) {
        alert("Please fill in Date, Category, and Amount.");
        return;
      }

      // Determine which PHP script to call
      const url = currentEditId
        ? "php/expense_update.php"
        : "php/expense_add.php";

      fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(expenseData),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            loadExpenses(); // Reload the entire table from the DB
            addExpenseModal.hide();
          } else {
            alert(data.message);
          }
        });
    });

    // Function to DELETE
    const deleteExpense = (id) => {
      if (!confirm("Are you sure you want to delete this expense?")) return;

      fetch("php/expense_delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            // Find the row in the table and remove it
            const rowToRemove = expenseTableBody.querySelector(
              `tr[data-id='${id}']`
            );
            if (rowToRemove) {
              rowToRemove.remove();
            }
          } else {
            alert(data.message);
          }
        });
    };

    // --- New listener for the filter form ---
    const filterForm = document.getElementById("filterForm");
    filterForm.addEventListener("submit", (e) => {
      e.preventDefault(); // Stop the form from submitting

      // Get values from the filter form
      const startDate = document.getElementById("startDate").value;
      const endDate = document.getElementById("endDate").value;
      const category = document.getElementById("filterCategory").value;

      // Reload expenses using the filter values
      loadExpenses(startDate, endDate, category);
    });

    // --- INITIAL PAGE LOAD ---
    loadExpenses();
    loadCategoriesForModal();
    loadCategoriesForFilter(); // <-- ADDED THIS
  }

  // --- Category Page Logic (Added in Step 5) ---
  const categoryPage = document.getElementById("categoryList");
  const addCategoryForm = document.getElementById("addCategoryForm");

  if (categoryPage && addCategoryForm) {
    // Function to render a single category item
    const renderCategory = (category) => {
      const li = document.createElement("li");
      li.className =
        "list-group-item d-flex justify-content-between align-items-center";
      li.textContent = category.name;
      li.setAttribute("data-id", category.id);

      const deleteBtn = document.createElement("button");
      deleteBtn.className = "btn btn-danger btn-sm delete-category-btn";
      deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
      deleteBtn.addEventListener("click", () =>
        deleteCategory(category.id, li)
      );

      li.appendChild(deleteBtn);
      categoryPage.appendChild(li);
    };

    // Function to load all categories from DB
    const loadCategories = () => {
      // Clear current list
      categoryPage.innerHTML = "";

      fetch("php/category_get.php")
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            data.categories.forEach(renderCategory);
          } else {
            alert("Could not load categories.");
          }
        });
    };

    // Function to add a new category
    addCategoryForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const categoryNameInput = document.getElementById("categoryName");
      const categoryName = categoryNameInput.value.trim();

      if (!categoryName) return;

      fetch("php/category_add.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name: categoryName }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            renderCategory({ name: categoryName, id: data.id });
            categoryNameInput.value = ""; // Clear input
          } else {
            alert(data.message);
          }
        });
    });

    // Function to delete a category
    const deleteCategory = (id, listItem) => {
      if (!confirm("Are you sure you want to delete this category?")) return;

      fetch("php/category_delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id }),
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            listItem.remove(); // Remove from the page
          } else {
            alert(data.message);
          }
        });
    };

    // Initial load of categories when the page is ready
    loadCategories();
  }
  // --- Dashboard Page Logic (Added in Step 7) ---
  const dashboardPage = document.getElementById("recentTransactionsTableBody");

  if (dashboardPage) {
    const loadDashboardData = () => {
      fetch("php/dashboard_data.php")
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            // Update the summary cards
            const totalMonthEl = document.getElementById("totalMonth");
            const totalWeekEl = document.getElementById("totalWeek");

            totalMonthEl.textContent = `₹${parseFloat(data.totalMonth).toFixed(
              2
            )}`;
            totalWeekEl.textContent = `₹${parseFloat(data.totalWeek).toFixed(
              2
            )}`;

            // Populate the recent transactions table
            const tableBody = document.getElementById(
              "recentTransactionsTableBody"
            );
            tableBody.innerHTML = ""; // Clear it

            if (data.recent.length === 0) {
              tableBody.innerHTML =
                '<tr><td colspan="4" class="text-center">No recent transactions.</td></tr>';
              return;
            }

            data.recent.forEach((tx) => {
              // Format date from YYYY-MM-DD to DD-MM-YYYY
              const date = new Date(tx.expense_date + "T00:00:00");
              const formattedDate = date
                .toLocaleDateString("en-IN", {
                  day: "2-digit",
                  month: "2-digit",
                  year: "numeric",
                })
                .replace(/\//g, "-");

              const amount = parseFloat(tx.amount).toFixed(2);

              const row = `
                <tr>
                  <td>${formattedDate}</td>
                  <td>${tx.category_name}</td>
                  <td>${tx.description}</td>
                  <td class="text-end text-danger">-₹${amount}</td>
                </tr>
              `;
              tableBody.insertAdjacentHTML("beforeend", row);
            });
          }
        });
    };

    // Load the data when the page is ready
    loadDashboardData();
    const loadCategoryChart = () => {
      fetch("php/category_spending.php")
        .then((response) => response.json())
        .then((data) => {
          if (data.success && data.data.length > 0) {
            const ctx = document
              .getElementById("categoryChart")
              .getContext("2d");

            new Chart(ctx, {
              type: "pie",
              data: {
                labels: data.labels,
                datasets: [
                  {
                    label: "Spending",
                    data: data.data,
                    backgroundColor: [
                      "rgba(255, 99, 132, 0.8)",
                      "rgba(54, 162, 235, 0.8)",
                      "rgba(255, 206, 86, 0.8)",
                      "rgba(75, 192, 192, 0.8)",
                      "rgba(153, 102, 255, 0.8)",
                      "rgba(255, 159, 64, 0.8)",
                    ],
                    borderColor: "rgba(255, 255, 255, 0.5)",
                    hoverOffset: 4,
                  },
                ],
              },
              options: {
                responsive: true,
                plugins: {
                  legend: {
                    position: "top",
                  },
                  tooltip: {
                    callbacks: {
                      label: function (context) {
                        let label = context.label || "";
                        let value = context.raw || 0;
                        return `${label}: ₹${value.toFixed(2)}`;
                      },
                    },
                  },
                },
              },
            });
          } else {
            // Handle no data
            const chartArea =
              document.getElementById("categoryChart").parentElement;
            chartArea.innerHTML =
              '<p class="text-center">No spending data for this month.</p>';
          }
        });
    };

    // Call the new function
    loadCategoryChart();
  }
});
