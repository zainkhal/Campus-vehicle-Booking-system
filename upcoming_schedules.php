<?php include __DIR__.'/../includes/header.php'; ?>

<h2>Upcoming Schedules</h2>

<?php
$query = "
    SELECT 
        s.schedule_id,
        r.name AS route_name,
        b.reg_no,
        s.departure_datetime,
        s.arrival_datetime,
        s.status
    FROM schedules s
    JOIN routes r USING(route_id)
    JOIN buses b USING(bus_id)
    WHERE s.departure_datetime > NOW()
    ORDER BY s.departure_datetime ASC
";

$res = $conn->query($query);

echo '
<table class="table">
<tr>
    <th>ID</th>
    <th>Route</th>
    <th>Bus</th>
    <th>Departure</th>
    <th>Arrival</th>
    <th>Status</th>
</tr>
';

if ($res && $res->num_rows > 0) {
    
    while ($row = $res->fetch_assoc()) {
        echo '
        <tr>
            <td>'.$row['schedule_id'].'</td>
            <td>'.htmlspecialchars($row['route_name']).'</td>
            <td>'.htmlspecialchars($row['reg_no']).'</td>
            <td>'.$row['departure_datetime'].'</td>
            <td>'.$row['arrival_datetime'].'</td>
            <td>'.htmlspecialchars($row['status']).'</td>
        </tr>
        ';
    }

} else {
    echo '
    <tr>
        <td colspan="6" style="color:gray;">No upcoming schedules found.</td>
    </tr>
    ';
}

echo '</table>';
?>

<?php include __DIR__.'/../includes/footer.php'; ?>
