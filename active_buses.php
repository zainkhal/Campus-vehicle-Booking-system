<?php include __DIR__.'/../includes/header.php'; ?>
<h2>Active Buses</h2>
<?php $res = $conn->query("SELECT * FROM buses WHERE status='ACTIVE'"); ?>
<table class="table"><tr><th>ID</th><th>Reg No</th><th>Model</th><th>Status</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr><td><?= $r['bus_id'] ?></td><td><?= htmlspecialchars($r['reg_no']) ?></td><td><?= htmlspecialchars($r['model']) ?></td><td><?= $r['status'] ?></td></tr>
<?php endwhile; ?></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
