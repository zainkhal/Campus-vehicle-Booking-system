<?php
session_start();

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email = $_POST['email'];
    $role  = $_POST['role'];
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("
        SELECT user_id, name, password, role
        FROM users
        WHERE email = ? AND role = ?
    ");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();

    $res = $stmt->get_result();

    if($res->num_rows == 1){

        $user = $res->fetch_assoc();

        if($pass == $user['password']){

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;

     }else{
        echo "<p>Wrong password</p>";
     }


    } else {
        echo "<p>Invalid email or role</p>";
    }
}

?>

<!-- NOW include header after PHP redirect logic -->
<?php include 'includes/header.php'; ?>

<h2>Login</h2>

<form method="post">

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Login As</label>
    <select name="role" required>
        <option value="">Choose...</option>
        <option value="student">Student</option>
        <option value="admin">Admin</option>
    </select>

    <button type="submit">Login</button>

</form>
