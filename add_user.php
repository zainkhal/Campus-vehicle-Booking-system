<?php 
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>
<h2>Add User</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];
    $role       = $_POST['role'];
    $phone      = $_POST['phone'];
    $department = $_POST['department'];

    // Prepare SQL
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, phone, department) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $password, $role, $phone, $department);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>User added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<form method="POST" action="">
    Name: <input type="text" name="name" required><br><br>
    
    Email: <input type="email" name="email" required><br><br>
    
    Password: <input type="password" name="password" required><br><br>

    Role:
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="student">Student</option>
    </select><br><br>

    Phone: <input type="text" name="phone"><br><br>

    Department: <input type="text" name="department"><br><br>

    <button type="submit">Add User</button>
</form>

</body>
</html>
