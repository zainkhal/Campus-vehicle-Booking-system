<?php
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<main class="container 
    <?php echo ($_SESSION['role'] == 'student') ? 'dashboard-student' : 'dashboard-admin'; ?>">


<h2>Dashboard</h2>
<p class="notice">Admin and students can access dashboard</p>
<section>
  <h3>Quick Reports</h3>
  <ul>
    
    <?php if($_SESSION['role'] == 'admin'): ?>

        <li><a href="reports/upcoming_schedules.php">Upcoming schedules</a></li>
        <li><a href="reports/active_buses.php">Active buses</a></li>
        <li><a href="reports/route_stops.php">Routes & stops</a></li>
        <li><a href="reports/audit_log.php">Audit logs</a></li>
        <li><a href="reports/booking_history.php">Booking History</a></li>
        <li><a href="reports/payments_report.php">Payments</a></li>
        <li><a href="reports/schedule_overview.php">Schedule Overview</a></li>

    <?php elseif($_SESSION['role'] == 'student'): ?>

        <li><a href="reports/active_buses.php">Active buses</a></li>
        <li><a href="reports/upcoming_schedules.php">Upcoming schedules</a></li>
        <li><a href="reports/route_stops.php">Routes & stops</a></li>
        <li><a href="reports/schedule_overview.php">Schedule Overview</a></li>

    <?php endif; ?>

  </ul>
</section>

<?php include 'includes/footer.php'; ?>
