<?php

$conn = new mysqli("localhost","root","root","patient_register");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
// echo "Connected ";

?>