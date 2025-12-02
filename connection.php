<?php

$host = "localhost";
$user = "root";
$pass = "";
$data = "test";

$conn = new mysqli ($host, $user, $pass, $data);

if($conn->connect_error) {
    echo "Connection could not be established.";
}

?>
