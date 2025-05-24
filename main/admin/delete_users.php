<?php
session_start();
include("../conn.php");

if (isset($_POST["delete"])) {
    $id = $_POST["id"];
    $input_password = $_POST["admin_password"];

    // Get the current admin username from session
    if (!isset($_SESSION['admin_username'])) {
        echo "<script>alert('Session expired. Please login again.'); window.location.href='admin_login.php';</script>";
        exit;
    }

    $admin_username = $_SESSION['admin_username'];

    // Fetch password hash from DB
    $stmt = $conn->prepare("SELECT password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $admin_username);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

    

    if ($input_password !== $hashed_password) {
        echo "<script>alert('❌ Incorrect admin password.'); window.location.href='admin_view_users.php';</script>";
        exit;
    }


    // Proceed to delete from XML
    $xml = new domdocument("1.0");
    $xml->load('../../data/xml/users.xml');
    $root = $xml->getElementsByTagName("users")[0];
    $users = $xml->getElementsByTagName('user');

    foreach ($users as $user) {
        if ($user->getAttribute("id") == $id) {
            $root->removeChild($user);
            $xml->save("../../data/xml/users.xml");
            echo "<script>alert('✅ User deleted successfully!'); window.location.href='admin_view_users.php';</script>";
            exit;
        }
    }

    echo "<script>alert('⚠️ User not found.'); window.location.href='admin_view_users.php';</script>";
}
?>
