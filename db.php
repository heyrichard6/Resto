<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "db";


$initial_conn = new mysqli($servername, $username, $password);

if ($initial_conn->connect_error) {
    die("Connection failed: " . $initial_conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!$initial_conn->query($sql)) {
    echo "Error creating database: " . $initial_conn->error;
}

$initial_conn->close();
?>
