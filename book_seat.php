<?php include __DIR__.'/../includes/header.php'; ?>

<h2>Book a Seat</h2>

<?php

/* Fetch only students */
$students = $conn->query("
    SELECT user_id, name
    FROM users
    WHERE role='student'
");

/* Fetch schedules */
$schedules = $conn->query("
    SELECT s.schedule_id,
           r.name AS route_name,
           b.bus_id,
           s.departure_datetime
    FROM schedules s
    JOIN routes r USING(route_id)
    JOIN buses b USING(bus_id)
    WHERE s.departure_datetime > '2025-12-01 08:00:00'
      AND s.status='SCHEDULED'
");

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $user_id     = $_POST['user_id'];
    $schedule_id = $_POST['schedule_id'];
    $seats       = (int)$_POST['seats'];

    // Insert booking
    $stmt = $conn->prepare("
        INSERT INTO bookings (schedule_id, user_id, payment_id, booking_time, status)
        VALUES (?, ?, NULL, NOW(), 'PENDING')
    ");

    $stmt->bind_param("ii", $schedule_id, $user_id);

    if($stmt->execute()){

        $conn->query("
            INSERT INTO audit_logs(user_id, action, action_time, details)
            VALUES ($user_id,'Booking', NOW(), 'Booked schedule_id=$schedule_id')
        ");

        echo '<p class="notice">Booking successful!</p>';

    } else {
        echo '<p class="notice">Error: '.$conn->error.'</p>';
    }
}

?>

<form method="post">

    <!-- Student Selection -->
    <label>Select Student</label>
    <select name="user_id" required>
        <option value="">-- Choose Student --</option>

        <?php while($st = $students->fetch_assoc()): ?>
            <option value="<?= $st['user_id']; ?>">
                <?= htmlspecialchars($st['name']); ?>
            </option>
        <?php endwhile; ?>

    </select>


    <!-- Schedule Selection -->
    <label>Select Schedule</label>
    <select name="schedule_id" required>
        <option value="">-- Choose Schedule --</option>

        <?php
        if($schedules && $schedules->num_rows > 0):
            while($s = $schedules->fetch_assoc()):
        ?>
                <option value="<?= $s['schedule_id']; ?>">
                    <?= htmlspecialchars($s['route_name']." - ".$s['bus_id']." @ ".$s['departure_datetime']); ?>
                </option>
        <?php
            endwhile;
        else:
        ?>
            <option disabled>No schedules available</option>
        <?php endif; ?>

    </select>

    <!-- Seats -->
    <label>Seats</label>
    <input name="seats" type="number" value="1" min="1">

    <button type="submit">Book</button>

</form>

<?php include __DIR__.'/../includes/footer.php'; ?>
