<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Trainer') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trainer Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f8f9fa; }
        .header { background: #17a2b8; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 30px; }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        a.logout { color: #fff; text-decoration: underline; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">
    <h2>Trainer Dashboard</h2>
    <div>Welcome, Coach <b><?php echo $_SESSION['username']; ?></b> | <a href="logout.php" class="logout">Logout</a></div>
</div>

<div class="container">
    <div class="box">
        <h3>📋 Assigned Members</h3>
        <p> You currently have 0 assigned members.</p>
    </div>

    <div class="box">
        <h3>🏋️ Create Workout Routine</h3>
        <button style="padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Add Routine for Member</button>
    </div>
</div>

</body>
</html>