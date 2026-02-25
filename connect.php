<?php
function connectdb() {
    $host = "localhost";
    $username = "root";
    $password = ""; // 
    $dbname = "fabrixo_db";

    $conn = new mysqli($host, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>
