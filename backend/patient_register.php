<?php
include "dbconnection.php";


$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$gender = $_POST['gender'];



$sql = "INSERT INTO details (fname,lname,email,contact,password,cpassword,gender) VALUES ('$fname','$lname','$email','$contact','$password','$cpassword','$gender')";

if ($conn->query($sql) === TRUE) {
   header("Location:../patient/register.html");
// echo "success";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>