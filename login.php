<?php
session_start();
include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == "admin") {
            header("Location: admin/maintenance.php");
        } elseif ($row['role'] == "vendor") {
            header("Location: vendor/main.php");
        } else {
            header("Location: user/vendor_list.php");
        }
    } else {
        echo "Invalid Login!";
    }
}
?>

