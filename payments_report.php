<?php include __DIR__.'/../includes/header.php'; ?>
<h2>Payments Report</h2>
<?php $res = $conn->query("SELECT b.booking_id, b.user_id, u.name, b.status FROM bookings b JOIN users u USING(user_id) ORDER BY b.booking_time DESC"); ?>
<table class="table"><tr><th>Booking</th><th>User</th><th>Payment Status</th></tr>
<?php while($r=$res->fetch_assoc()): ?><tr><td><?= $r['booking_id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['status'] ?></td></tr><?php endwhile; ?></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
