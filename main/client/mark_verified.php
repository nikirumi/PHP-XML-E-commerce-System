<?php
include("../conn.php");

if (isset($_GET['username'])) {
    $username = $_GET['username'];

    // Update the verified column for this username
    $stmt = $conn->prepare("UPDATE client SET verified = 1 WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->close();
}

header("Location: client_login.php");
exit;
?>