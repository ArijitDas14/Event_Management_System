<form method="POST">
    Vendor ID: <input type="text" name="vendor_id" required><br>

    Duration:
    <input type="radio" name="duration" value="6 months" checked> 6 Months
    <input type="radio" name="duration" value="1 year"> 1 Year
    <input type="radio" name="duration" value="2 years"> 2 Years

    <button type="submit">Add Membership</button>
</form>
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}
?>
