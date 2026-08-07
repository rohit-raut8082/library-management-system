<?php

//Create Connection 

$conn = new mysqli(SERVER_NAME, USER_NAME, PASSWORD, DATABASE);

//Check Connection

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Unable to connect to the database. Please try again later.");
}
// echo "Database Connected Successfully";

?>