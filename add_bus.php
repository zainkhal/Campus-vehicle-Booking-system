<?php 
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Bus</title>
</head>
<body>
<h2>Add Bus</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $reg_no = $_POST['reg_no'];
    $model  = $_POST['model'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO buses (reg_no, model, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $reg_no, $model, $status);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Bus added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<form method="POST" action="">
    Registration No: <input type="text" name="reg_no" required><br><br>

    Model: <input type="text" name="model" required><br><br>

    Status:
    <select name="status" required>
        <option value="ACTIVE">ACTIVE</option>
        <option value="INACTIVE">INACTIVE</option>
    </select><br><br>

    <button type="submit">Add Bus</button>
</form>

</body>
</html>
