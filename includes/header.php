<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Define base URL for consistent linking
$base_url = 'http://localhost/mini%20project'; // Adjust if running in a different subfolder
// A helper to get the relative path if needed, but absolute path from root is safer for includes if configured.
// For simplicity in XAMPP, we'll assume the user runs it from localhost/mini project/
// We can also use relative paths like ./ and ../ depending on where the file is.
// Let's use a simple relative path strategy or a defined constant.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department-Wise Digital Notice Board</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/mini%20project/css/style.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="/mini%20project/index.php">
                <i class="fas fa-university fa-lg"></i>
                <span>Campus Notices</span>
            </a>
            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"
                            href="/mini%20project/index.php">Home</a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"
                                href="/mini%20project/admin/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a class="btn-3d btn-3d-danger text-decoration-none px-4 py-2" style="font-size: 0.85rem;"
                                href="/mini%20project/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a class="btn-3d text-decoration-none px-4 py-2" style="font-size: 0.85rem;"
                                href="/mini%20project/login.php">Admin Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5" style="min-height: 80vh;">