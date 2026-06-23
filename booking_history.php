<?php include __DIR__.'/../includes/header.php'; ?>

<h2>Booking History (All)</h2>

<?php
$res = $conn->query("
    SELECT 
        b.*, 
        u.name AS user_name,
        r.name AS route_name
    FROM bookings b
    JOIN users u ON b.user_id=u.user_id
    JOIN schedules s ON b.schedule_id=s.schedule_id
    JOIN routes r ON s.route_id=r.route_id
    ORDER BY b.booking_time DESC
");
?>

<table class="table">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Route</th>
    <th>Seats</th>
    <th>Status</th>
</tr>

<?php while($r=$res->fetch_assoc()): ?>

<tr>
    <td><?= $r['booking_id'] ?></td>
    <td><?= htmlspecialchars($r['user_name']) ?></td>
    <td><?= htmlspecialchars($r['route_name']) ?></td>

    <td><?= isset($r['seats']) ? $r['seats'] : 'N/A' ?></td>

    <td><?= $r['status'] ?></td>
</tr>

<?php endwhile; ?>

</table>

<?php include __DIR__.'/../includes/footer.php'; ?>
