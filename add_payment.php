<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
$members = $conn->query("SELECT * FROM Member");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];
    $status = $_POST['status'];

    $sql = "INSERT INTO Payment (member_id, amount_paid, payment_date, payment_method, status) 
            VALUES ('$member_id', '$amount_paid', '$payment_date', '$payment_method', '$status')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Payment Recorded Successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Payment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 40px; }
        .form-box { max-width: 450px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>💳 Record Member Payment</h2>
    <?php if($msg != "") echo "<p style='color:green;'>$msg</p>"; ?>
    <form action="" method="POST">
        <label>Select Member</label>
        <select name="member_id" required>
            <option value="">-- Select Member --</option>
            <?php while($m = $members->fetch_assoc()) { ?>
                <option value="<?php echo $m['member_id']; ?>"><?php echo $m['name'] . " (ID: " . $m['member_id'] . ")"; ?></option>
            <?php } ?>
        </select>

        <label>Amount Paid (BDT)</label>
        <input type="number" step="0.01" name="amount_paid" required>

        <label>Payment Date</label>
        <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>

        <label>Payment Method</label>
        <select name="payment_method" required>
            <option value="Cash">Cash</option>
            <option value="bKash">bKash</option>
            <option value="Nagad">Nagad</option>
            <option value="Card">Credit/Debit Card</option>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="Paid">Paid</option>
            <option value="Pending">Pending</option>
        </select>

        <button type="submit">Save Payment</button>
    </form>
    <br>
    <a href="dashboard_admin.php">Back to Dashboard</a>
</div>

</body>
</html>