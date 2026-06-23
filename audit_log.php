<?php include __DIR__.'/../includes/header.php'; ?>
<h2>Audit Logs</h2>
<?php $res = $conn->query("SELECT a.*, u.name FROM audit_logs a LEFT JOIN users u USING(user_id) ORDER BY a.action_time DESC"); ?>
<table class="table"><tr><th>Time</th><th>User</th><th>Action</th><th>Details</th></tr>
<?php while($r=$res->fetch_assoc()): ?><tr><td><?= $r['action_time'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['action']) ?></td><td><?= htmlspecialchars($r['details']) ?></td></tr><?php endwhile; ?></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
