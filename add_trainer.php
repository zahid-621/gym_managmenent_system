<?php
session_start();
include('db_connect.php');

// Admin না হলে এক্সেস পাবে না
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $contact = $_POST['contact'];
    $salary = $_POST['salary'];
    $shift = $_POST['shift'];

    $sql = "INSERT INTO Trainer (name, specialization, contact, salary, shift) 
            VALUES ('$name', '$specialization', '$contact', '$salary', '$shift')";

    if ($conn->query($sql) === TRUE) {
        $msg = "New Trainer Added Successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Trainer</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 40px; }
        .form-box { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #17a2b8; color: white; border: none; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #138496; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>👟 Add New Trainer</h2>
    <?php if($msg != "") echo "<p style='color:green;'>$msg</p>"; ?>
    <form action="" method="POST">
        <label>Trainer Full Name</label>
        <input type="text" name="name" required>

        <label>Specialization (e.g. Bodybuilding, Yoga, Fitness)</label>
        <input type="text" name="specialization" required>

        <label>Contact Number</label>
        <input type="text" name="contact" required>

        <label>Salary (BDT)</label>
        <input type="number" step="0.01" name="salary" required>

        <label>Shift Timing</label>
        <select name="shift" required>
            <option value="Morning (6 AM - 12 PM)">Morning (6 AM - 12 PM)</option>
            <option value="Evening (4 PM - 10 PM)">Evening (4 PM - 10 PM)</option>
            <option value="Full Day">Full Day</option>
        </select>

        <button type="submit">Save Trainer</button>
    </form>
    <br>
    <a href="dashboard_admin.php">Back to Dashboard</a>
</div>

</body>
</html>