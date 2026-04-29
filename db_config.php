<?php
    $server = "localhost";
    $server_username = "root";
    $server_password = "";
    $database = "wsu_it";

    $conn = mysqli_connect($server, $server_username, $server_password, $database);
    
    if (!$conn) {
        die("Connection failed:" . mysqli_connect_error());
    } else {
        //echo "Connection successful!";
    }
?>