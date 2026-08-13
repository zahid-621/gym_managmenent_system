<?php
include('db_connect.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Password Security (Hashing)
    $role = $_POST['role'];

    // Username আগে থেকে আছে কি না চেক
    $check_user = "SELECT * FROM User WHERE username='$username'";
    $result = $conn->query($check_user);

    if ($result->num_rows > 0) {
        $message = "Username already exists!";
    } else {
        $sql = "INSERT INTO User (username, password, role) VALUES ('$username', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            $message = "Registration Successful! <a href='login.php'>Login Here</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gym Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 50px; }
        .card { max-width: 400px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background: #28a745; color: #fff; border: none; font-size: 16px; cursor: pointer; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="card">
    <h2>Gym System - Register</h2>
    <?php if($message != "") { echo "<p style='color:green;'>$message</p>"; } ?>
    <form action="" method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        
        <label>Password</label>
        <input type="password" name="password" required>
        
        <label>Role</label>
        <select name="role" required>
            <option value="Member">Member</option>
            <option value="Trainer">Trainer</option>
            <option value="Admin">Admin</option>
        </select>
        
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>