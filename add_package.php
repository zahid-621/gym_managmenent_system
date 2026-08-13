<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package_name = $_POST['package_name'];
    $duration_months = $_POST['duration_months'];
    $cost = $_POST['cost'];

    $sql = "INSERT INTO Package (package_name, duration_months, cost) 
            VALUES ('$package_name', '$duration_months', '$cost')";

    if ($conn->query($sql) === TRUE) {
        $msg = "New Membership Package Added!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Package</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 40px; }
        .form-box { max-width: 450px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, button { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #fd7e14; color: white; border: none; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #e06b0d; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>📦 Add Membership Package</h2>
    <?php if($msg != "") echo "<p style='color:green;'>$msg</p>"; ?>
    <form action="" method="POST">
        <label>Package Name (e.g. Monthly Gold, Annual VIP)</label>
        <input type="text" name="package_name" required>

        <label>Duration (in Months)</label>
        <input type="number" name="duration_months" required>

        <label>Cost (BDT)</label>
        <input type="number" step="0.01" name="cost" required>

        <button type="submit">Save Package</button>
    </form>
    <br>
    <a href="dashboard_admin.php">Back to Dashboard</a>
</div>

</body>
</html>