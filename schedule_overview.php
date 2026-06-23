<?php include __DIR__.'/../includes/header.php'; ?>
<h2>Schedule Overview</h2>
<?php $res = $conn->query("SELECT s.schedule_id, r.name AS route_name, b.reg_no, s.departure_datetime, s.arrival_datetime FROM schedules s JOIN routes r USING(route_id) JOIN buses b USING(bus_id)"); ?>
<table class="table"><tr><th>ID</th><th>Route</th><th>Bus</th><th>Departure</th><th>Arrival</th></tr>
<?php while($r=$res->fetch_assoc()): ?><tr><td><?= $r['schedule_id'] ?></td><td><?= htmlspecialchars($r['route_name']) ?></td><td><?= htmlspecialchars($r['reg_no']) ?></td><td><?= $r['departure_datetime'] ?></td><td><?= $r['arrival_datetime'] ?></td></tr><?php endwhile; ?></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
