<?php
include "dbconnection.php"; // Include the database connection file

// Retrieve the form input values
$username1 = $_POST['username1'];
$password2 = $_POST['password2'];

// Prepare the SQL statement to avoid SQL injection
$sql = "SELECT * FROM admin WHERE username1 = '$username1'";
$result = mysqli_query($conn, $sql);

if ($result) {
    $userData = $result->fetch_assoc();

    // Check if the user exists
    if ($result->num_rows == 0) {
        echo 'User does not exist!';
    } else {
        $passwordFromDb = $userData['password2']; // Fetch the password from the DB

        // Verify the password
        if ($password2 != $passwordFromDb) { // Use $password2 for the check
            echo 'Password does not match!';
        } else {
            session_start(); // Start the session
            $_SESSION = $userData; // Store the user data in the session
            header('Location: ../admin/index.php'); // Redirect to the homepage
            exit; // Ensure the script stops after the redirect
        }
    }
} else {
    echo "Error executing query: " . mysqli_error($conn); // Error handling for query failure
}

// Close the connection if needed (optional)
mysqli_close($conn);
?>
