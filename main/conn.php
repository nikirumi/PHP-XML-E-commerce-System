<?php

    ini_set("display_errors", 1);
    ini_set("display_startup_errors", 1);
    ini_set("error_reporting", E_ALL);

    $server = "localhost";
    $username = "root";
    $password = "";
    $db = "wst2_final_project";

    $conn = new mysqli($server, $username, $password, $db);

    if ($conn->connect_error) {
        die("Connection failed. Reason: ". $conn->connect_error);
    }

?>