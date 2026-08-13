<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Member') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f8f9fa; }
        .header { background: #343a40; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 30px; }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        a.logout { color: #ff4d4d; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">
    <h2>Member Dashboard</h2>
    <div>Welcome, <b><?php echo $_SESSION['username']; ?></b> | <a href="logout.php" class="logout">Logout</a></div>
</div>

<div class="container">
    <div class="box">
        <h3>💪 Your Gym Status</h3>
        <p><b>Subscription Status:</b> Active</p>
        <p><b>Assigned Trainer:</b> Not Assigned Yet</p>
    </div>

    <div class="box">
        <h3>📅 Daily Workout Plan</h3>
        <ul>
            <li>Push-ups: 3 Sets x 15 Reps</li>
            <li>Treadmill: 20 Mins</li>
            <li>Dumbbell Press: 3 Sets x 12 Reps</li>
        </ul>
    </div>
</div>

</body>
</html>