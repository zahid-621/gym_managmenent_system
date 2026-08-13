<?php
session_start();
include('db_connect.php');

// Admin না হলে ঢুকতে দেবে না
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

// 1. Member List Query
$sql_members = "SELECT Member.*, Trainer.name AS trainer_name 
                FROM Member 
                LEFT JOIN Trainer ON Member.trainer_id = Trainer.trainer_id";
$members = $conn->query($sql_members);

// 2. Trainer List Query
$sql_trainers = "SELECT * FROM Trainer";
$trainers = $conn->query($sql_trainers);

// 3. Package List Query
$sql_packages = "SELECT * FROM Package";
$packages = $conn->query($sql_packages);

// 4. Payment History Query (Member-এর নামসহ)
$sql_payments = "SELECT Payment.*, Member.name AS member_name 
                 FROM Payment 
                 JOIN Member ON Payment.member_id = Member.member_id 
                 ORDER BY Payment.payment_date DESC";
$payments = $conn->query($sql_payments);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Gym Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        .header { background: #212529; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 30px; }
        .btn { padding: 8px 12px; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-left: 5px; font-size: 14px; }
        .btn-success { background: #28a745; }
        .btn-info { background: #17a2b8; }
        .btn-orange { background: #fd7e14; }
        .btn-purple { background: #6f42c1; }
        .section-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #343a40; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .badge-paid { background: #28a745; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-pending { background: #dc3545; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>

<div class="header">
    <h2>🏋️ Gym Management - Full Admin Dashboard</h2>
    <div>Welcome, <b>Admin</b> | <a href="logout.php" style="color: #ff6b6b; font-weight: bold;">Logout</a></div>
</div>

<div class="container">

    <!-- 1. MEMBER SECTION -->
    <div class="section-box">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3>📋 Registered Members List</h3>
            <div>
                <a href="add_member.php" class="btn btn-success">+ Add New Member</a>
                <a href="add_package.php" class="btn btn-orange">+ Add Package</a>
                <a href="add_payment.php" class="btn btn-purple">+ Record Payment</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Join Date</th>
                    <th>Emergency Contact</th>
                    <th>Assigned Trainer</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($members && $members->num_rows > 0) {
                    while($row = $members->fetch_assoc()) { 
                ?>
                    <tr>
                        <td><?php echo $row['member_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['contact']; ?></td>
                        <td><?php echo $row['join_date']; ?></td>
                        <td><?php echo $row['emergency_contact']; ?></td>
                        <td><?php echo $row['trainer_name'] ? $row['trainer_name'] : '<span style="color:red;">None</span>'; ?></td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No members found!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- 2. PAYMENT HISTORY SECTION -->
    <div class="section-box">
        <h3>💳 Recent Payment Records</h3>
        <table>
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Member Name</th>
                    <th>Amount Paid</th>
                    <th>Payment Date</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($payments && $payments->num_rows > 0) {
                    while($p = $payments->fetch_assoc()) { 
                ?>
                    <tr>
                        <td><?php echo $p['payment_id']; ?></td>
                        <td><?php echo $p['member_name']; ?></td>
                        <td>BDT <?php echo number_format($p['amount_paid'], 2); ?></td>
                        <td><?php echo $p['payment_date']; ?></td>
                        <td><?php echo $p['payment_method']; ?></td>
                        <td>
                            <span class="<?php echo $p['status'] == 'Paid' ? 'badge-paid' : 'badge-pending'; ?>">
                                <?php echo $p['status']; ?>
                            </span>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No payment history found!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- 3. TRAINER & PACKAGE SECTION (2-Column Grid) -->
    <div style="display: flex; gap: 20px;">
        
        <!-- TRAINER LIST -->
        <div class="section-box" style="flex: 1;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>👟 Gym Trainers</h3>
                <a href="add_trainer.php" class="btn btn-info">+ Add Trainer</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Shift</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($trainers && $trainers->num_rows > 0) {
                        while($t = $trainers->fetch_assoc()) { 
                    ?>
                        <tr>
                            <td><?php echo $t['name']; ?></td>
                            <td><?php echo $t['specialization']; ?></td>
                            <td><?php echo $t['shift']; ?></td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align:center;'>No trainers added yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- PACKAGE LIST -->
        <div class="section-box" style="flex: 1;">
            <h3>📦 Active Membership Packages</h3>
            <table>
                <thead>
                    <tr>
                        <th>Package Name</th>
                        <th>Duration</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($packages && $packages->num_rows > 0) {
                        while($pkg = $packages->fetch_assoc()) { 
                    ?>
                        <tr>
                            <td><?php echo $pkg['package_name']; ?></td>
                            <td><?php echo $pkg['duration_months']; ?> Month(s)</td>
                            <td>BDT <?php echo number_format($pkg['cost'], 2); ?></td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align:center;'>No packages created yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>