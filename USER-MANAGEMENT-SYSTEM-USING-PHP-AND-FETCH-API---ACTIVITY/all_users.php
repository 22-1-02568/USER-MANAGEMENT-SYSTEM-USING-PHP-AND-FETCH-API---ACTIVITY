<?php
require_once 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect if not admin
if(!$_SESSION['is_admin']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users - User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/cyborg/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">User Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="all_users.php">All Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="logoutBtn">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">All Users</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="bi bi-plus-circle"></i> Add User
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="searchInput" placeholder="Search by username, firstname, or lastname...">
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Admin</th>
                                <th>Date Added</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody">
                            <tr>
                                <td colspan="6" class="text-center">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="mb-3">
                            <label for="modal_username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="modal_username" name="username" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_firstname" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="modal_firstname" name="firstname" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_lastname" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="modal_lastname" name="lastname" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="modal_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="modal_password" name="password" required>
                            <small class="form-text text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="mb-3">
                            <label for="modal_confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="modal_confirm_password" name="confirm_password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="modal_is_admin" name="is_admin">
                            <label class="form-check-label" for="modal_is_admin">Administrator</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveUserBtn">Save User</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let searchTimeout;
        const addUserModalEl = document.getElementById('addUserModal');
        const addUserModal = new bootstrap.Modal(addUserModalEl);

        // Load all users on page load
        window.addEventListener('DOMContentLoaded', () => {
            loadUsers();
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const searchTerm = e.target.value.trim();

            searchTimeout = setTimeout(() => {
                searchUsers(searchTerm);
            }, 500);
        });

        // Logout functionality
        document.getElementById('logoutBtn').addEventListener('click', async (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'logout');

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin' // <-- add this
                });

                const data = await response.json();
                if(data.success) {
                    window.location.href = 'login.php';
                }
            } catch(error) {
                console.error('Logout error:', error);
                window.location.href = 'login.php';
            }
        });

        // Username validation in modal
        let modalUsernameTimeout;
        document.getElementById('modal_username').addEventListener('input', async (e) => {
            clearTimeout(modalUsernameTimeout);
            const username = e.target.value.trim();

            if(username.length < 3) return;

            modalUsernameTimeout = setTimeout(async () => {
                const formData = new FormData();
                formData.append('action', 'check_username');
                formData.append('username', username);

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin' // <-- add this
                    });

                    const data = await response.json();

                    if(data.exists) {
                        e.target.classList.add('is-invalid');
                        e.target.classList.remove('is-valid');
                    } else {
                        e.target.classList.add('is-valid');
                        e.target.classList.remove('is-invalid');
                    }
                } catch(error) {
                    console.error('Error checking username:', error);
                }
            }, 500);
        });

        // Save user button
        document.getElementById('saveUserBtn').addEventListener('click', async () => {
            const form = document.getElementById('addUserForm');
            const formData = new FormData(form);
            formData.append('action', 'add_user');

            const username = formData.get('username').trim();
            const firstname = formData.get('firstname').trim();
            const lastname = formData.get('lastname').trim();
            const password = formData.get('password');
            const confirm_password = formData.get('confirm_password');
            const is_admin = document.getElementById('modal_is_admin').checked;

            // Validation
            if(!username || !firstname || !lastname || !password || !confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'All fields are required'
                });
                return;
            }

            if(password.length < 8) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Password must be at least 8 characters'
                });
                return;
            }

            if(password !== confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Passwords do not match'
                });
                return;
            }

            // Update form data with cleaned values
            formData.set('username', username);
            formData.set('firstname', firstname);
            formData.set('lastname', lastname);
            formData.set('is_admin', is_admin ? '1' : '0');

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    addUserModal.hide();
                    form.reset();
                    document.getElementById('modal_username').classList.remove('is-valid', 'is-invalid');
                    loadUsers();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            } catch(error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.'
                });
            }
        });

        // Reset form when modal is closed
        addUserModalEl.addEventListener('hidden.bs.modal', () => {
            document.getElementById('addUserForm').reset();
            document.getElementById('modal_username').classList.remove('is-valid', 'is-invalid');
        });

        async function loadUsers() {
            const formData = new FormData();
            formData.append('action', 'get_all_users');

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin' // <-- add this
                });

                const data = await response.json();

                if(data.success) {
                    displayUsers(data.users);
                } else {
                    document.getElementById('userTableBody').innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center text-danger">Error loading users</td>
                        </tr>
                    `;
                }
            } catch(error) {
                console.error('Error loading users:', error);
                document.getElementById('userTableBody').innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-danger">Error loading users</td>
                    </tr>
                `;
            }
        }

        async function searchUsers(searchTerm) {
            const formData = new FormData();
            formData.append('action', 'search_users');
            formData.append('search', searchTerm);

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin' // <-- add this
                });

                const data = await response.json();

                if(data.success) {
                    displayUsers(data.users);
                }
            } catch(error) {
                console.error('Error searching users:', error);
            }
        }

        function displayUsers(users) {
            const tbody = document.getElementById('userTableBody');

            if(users.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center">No users found</td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = users.map(user => `
                <tr>
                    <td>${user.id}</td>
                    <td>${escapeHtml(user.username)}</td>
                    <td>${escapeHtml(user.firstname)}</td>
                    <td>${escapeHtml(user.lastname)}</td>
                    <td>${user.is_admin == 1 ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>${formatDate(user.date_added)}</td>
                </tr>
            `).join('');
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>