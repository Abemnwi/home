<?php 
// includes/header.php
require_once __DIR__ . '/db.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Reminder System</title>
    <!-- Premium Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- FontAwesome for Icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Navigation -->
        <nav class="navbar">
            <a href="index.php" class="nav-brand">
                <i class="fa-solid fa-pills"></i>
                Medminder
            </a>
            
            <div class="nav-links">
                <?php if(isLoggedIn()): ?>
                    <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
                    <a href="medicine-management.php" class="nav-link"><i class="fa-solid fa-capsules"></i> Medicines</a>
                    <a href="schedule.php" class="nav-link"><i class="fa-regular fa-calendar-check"></i> Schedule</a>
                    <a href="alerts.php" class="nav-link"><i class="fa-regular fa-bell"></i> Alerts</a>
                    <a href="history.php" class="nav-link"><i class="fa-solid fa-clock-rotate-left"></i> History</a>
                    <a href="settings.php" class="nav-link"><i class="fa-solid fa-gear"></i> Settings</a>
                    <a href="logout.php" class="btn btn-outline" style="margin-left: 1rem;">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Sign In</a>
                    <a href="register.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </nav>
        
        <main class="main-content">
