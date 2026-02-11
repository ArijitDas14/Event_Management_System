if ($_SESSION['role'] != "user") {
    header("Location: ../login.php");
    exit();
}
