<?php
session_start();
include('db_connect.php');

$msg = "";

// Trainer List লোড করার জন্য
$trainers = $conn->query("SELECT * FROM Trainer");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $join_date = $_POST['join_date'];
    $emergency_contact = $_POST['emergency_contact'];
    $trainer_id = $_POST['trainer_id'] != "" ? $_POST['trainer_id'] : "NULL";

    $sql = "INSERT INTO Member (name, contact, join_date, emergency_contact, trainer_id) 
            VALUES ('$name', '$contact', '$join_date', '$emergency_contact', $trainer_id)";

    if ($conn->query($sql) === TRUE) {
        $msg = "New Member Added Successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Member</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 40px; }
        .form-box { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>➕ Add New Member</h2>
    <?php if($msg != "") echo "<p style='color:green;'>$msg</p>"; ?>
    <form action="" method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Contact Number</label>
        <input type="text" name="contact" required>

        <label>Join Date</label>
        <input type="date" name="join_date" required>

        <label>Emergency Contact</label>
        <input type="text" name="emergency_contact" required>

        <label>Assign Trainer (Optional)</label>
        <select name="trainer_id">
            <option value="">-- Select Trainer --</option>
            <?php while($t = $trainers->fetch_assoc()) { ?>
                <option value="<?php echo $t['trainer_id']; ?>"><?php echo $t['name'] . " (" . $t['specialization'] . ")"; ?></option>
            <?php } ?>
        </select>

        <button type="submit">Save Member</button>
    </form>
    <br>
    <a href="dashboard_admin.php">Back to Dashboard</a>
</div>

</body>
</html>