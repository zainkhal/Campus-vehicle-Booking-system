<?php 
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Stop</title>
</head>
<body>
<h2>Add Stop</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $route_id = $_POST['route_id'];

    $stmt = $conn->prepare("INSERT INTO stops (name, route_id) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $route_id);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Stop added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<form method="POST" action="">
    Stop Name: <input type="text" name="name" required><br><br>

    Route:
    <select name="route_id" required>
        <option value="">Select Route</option>
        <?php
        $result = $conn->query("SELECT route_id, origin, destination FROM routes");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['route_id'] . "'>" 
                 . $row['origin'] . " → " . $row['destination'] . "</option>";
        }
        ?>
    </select><br><br>

    <button type="submit">Add Stop</button>
</form>

</body>
</html>
