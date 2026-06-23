<?php
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Schedule</title>
</head>
<body>
<h2>Add Schedule</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $route_id       = $_POST['route_id'];
    $bus_id         = $_POST['bus_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time   = $_POST['arrival_time'];
    $status         = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO schedules (schedule_id, route_id, bus_id, departure_time, arrival_time, status) VALUES  (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $route_id, $departure_time, $arrival_time, $status);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Schedule added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<form method="POST" action="">
    Route:
    <select name="route_id" id="route" required onchange="fetchStops(this.value)">
        <option value="">Select Route</option>
        <?php
        $result = $conn->query("SELECT route_id, origin, destination FROM routes");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['route_id'] . "'>" 
                 . $row['origin'] . " → " . $row['destination'] . "</option>";
        }
        ?>
    </select><br><br>

    Bus:
    <select name="bus_id" id="bus" required onchange="fetchStops(this.value)">
        <option value="">Select Bus</option>
        <?php
        $result = $conn->query("SELECT bus_id, reg_no, model, status FROM buses");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['bus_id'] . "'>" 
                 . $row['reg_no'] . " → " . $row['model'] . " → " . $row['status'] . "</option>";
        }
        ?>
    </select><br><br>

    Departure Time: <input type="time" name="departure_time" required><br><br>
    Arrival Time: <input type="time" name="arrival_time" required><br><br>

    Status:
    <select name="status" required>
        <option value="">Select Status</option>
        <option value="SCHEDULED">SCHEDULED</option>
        <option value="Not SCHEDULED">Not SCHEDULED</option>
    </select><br><br>

    <button type="submit">Add Schedule</button>
</form>

<script>
function fetchStops(routeId) {
    const stopSelect = document.getElementById('stop');
    stopSelect.innerHTML = '<option value="">Loading...</option>';

            });
        })
        .catch(err => {
            stopSelect.innerHTML = '<option value="">Error loading stops</option>';
            console.error(err);
        });
}
</script>

</body>
</html>
