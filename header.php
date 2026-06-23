<?php
// Start Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Connect DB
include_once __DIR__ . '/../config.php';

// Get user role safely
$role = $_SESSION['role'] ?? null;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Campus Vehicle Booking</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="/frontend_php_project/styles.css">
</head>
<body>

<header class="topbar">

    <h1>
        <a href="/frontend_php_project/index.php">Campus Vehicle Booking</a>
    </h1>

    <nav>

        <!-- Dashboard always visible -->
        <a href="/frontend_php_project/index.php">Dashboard</a>

        <!-- Admin Only Links -->
        <?php if($role == 'admin'): ?>
            |
            <a href="/frontend_php_project/admin/add_user.php">Add User</a> |
            <a href="/frontend_php_project/admin/add_bus.php">Add Bus</a> |
            <a href="/frontend_php_project/admin/add_route.php">Add Route</a> |
            <a href="/frontend_php_project/admin/add_stop.php">Add Stop</a> |
            <a href="/frontend_php_project/admin/add_schedule.php">Add Schedule</a>
        <?php endif; ?>

        <!-- Student Only Links -->
        <?php if($role == 'student'): ?>
            |
            <a href="/frontend_php_project/student/book_seat.php">Book Seat</a> |
            <a href="/frontend_php_project/student/my_bookings.php">My Bookings</a>
        <?php endif; ?>

        <!-- Logout visible when login -->
        <?php if($role): ?>
            |
            <a href="/frontend_php_project/logout.php">Logout</a>
        <?php endif; ?>

    </nav>

</header>

<main class="container">
