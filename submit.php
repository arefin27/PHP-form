<?php
include "connection.php";

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];
$designation = $_POST['designation'];
$salary = $_POST['salary'];

$sql = "INSERT INTO employee(name, email, mobile, gender, designation, salary) VALUES('$name', '$email', '$mobile', '$gender', '$designation', '$salary')";

if($conn->query($sql)===TRUE) {
    header('location: index.php');
} else {
    echo "Failed to insert data";
}

?>