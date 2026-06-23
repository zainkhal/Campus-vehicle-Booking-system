<?php include __DIR__.'/../includes/header.php'; ?>

<h2>All Bookings</h2>

<?php

$stmt = $conn->prepare("
    SELECT 
        b.booking_id,
        r.name AS route_name,
        s.departure_datetime,
        b.status
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.schedule_id
    JOIN routes r ON s.route_id = r.route_id
    ORDER BY b.booking_time DESC
");

$stmt->execute();
$res = $stmt->get_result();

?>

<table class="table">
<tr>
    <th>ID</th>
    <th>Route</th>
    <th>Departure</th>
    <th>Status</th>
</tr>

<?php while($row=$res->fetch_assoc()): ?>

<tr>
    <td><?= $row['booking_id'] ?></td>
    <td><?= htmlspecialchars($row['route_name']) ?></td>
    <td><?= $row['departure_datetime'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>

<?php endwhile; ?>

</table>

<?php include __DIR__.'/../includes/footer.php'; ?>
