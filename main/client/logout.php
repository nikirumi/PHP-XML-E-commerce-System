<?php

    session_start();

    $_SESSION = array();

    session_destroy();

    header("Location: client_login.php");

    exit();

    $conn->close();

?>