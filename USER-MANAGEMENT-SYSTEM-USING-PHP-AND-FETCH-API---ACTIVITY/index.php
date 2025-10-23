<?php
require_once 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
$firstname = $_SESSION['firstname'];
$lastname = $_SESSION['lastname'];
$is_admin = $_SESSION['is_admin'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/cyborg/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #6f42c1;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <?php if($is_admin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="all_users.php">All Users</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="logoutBtn">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <h1 class="display-4 mb-4">Hello there, <?php echo htmlspecialchars($username); ?>!</h1>
                        <p class="lead">Welcome to your dashboard</p>
                        <hr class="my-4">
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h5>User Information</h5>
                                <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($firstname . ' ' . $lastname); ?></p>
                                <p><strong>Role:</strong> <?php echo $is_admin ? 'Administrator' : 'Regular User'; ?></p>
                            </div>
                            <div class="col-md-6">
                                <h5>Quick Actions</h5>
                                <?php if($is_admin): ?>
                                <a href="all_users.php" class="btn btn-primary mb-2 w-100">Manage Users</a>
                                <?php endif; ?>
                                <button id="logoutBtnMain" class="btn btn-danger w-100">Logout</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        async function logout() {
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
        }

        document.getElementById('logoutBtn').addEventListener('click', (e) => {
            e.preventDefault();
            logout();
        });

        document.getElementById('logoutBtnMain').addEventListener('click', () => {
            logout();
        });
    </script>
</body>
</html>