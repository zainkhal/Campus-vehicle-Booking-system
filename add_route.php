<?php 
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Route</title>
</head>
<body>
<h2>Add Route</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $origin      = $_POST['origin'];
    $destination = $_POST['destination'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO routes (origin, destination, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $origin, $destination, $description);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Route added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<form method="POST" action="">
    Origin: <input type="text" name="origin" required><br><br>

    Destination: <input type="text" name="destination" required><br><br>

    Description:
    <textarea name="description" rows="3" cols="40"></textarea><br><br>

    <button type="submit">Add Route</button>
</form>

</body>
</html>
