<?php include __DIR__.'/../includes/header.php'; ?>
<h2>Routes & Stops</h2>
<?php
$routes = $conn->query("SELECT * FROM routes ORDER BY route_id");
while($rt = $routes->fetch_assoc()){
  echo '<h3>'.htmlspecialchars($rt['name']).' ('.$rt['origin'].' → '.$rt['destination'].')</h3>';
  $st = $conn->prepare("SELECT name FROM stops WHERE route_id=?"); $st->bind_param('i',$rt['route_id']); $st->execute(); $res2 = $st->get_result();
  echo '<ul>';
  while($s = $res2->fetch_assoc()){ echo '<li>'.htmlspecialchars($s['name']).'</li>'; }
  echo '</ul>';
}
?>
<?php include __DIR__.'/../includes/footer.php'; ?>
