<?php

$host = 'db';
$user = 'myuser';
$pass = 'mypassword';
$dbname = 'mydatabase';

$mysqli = new mysqli($host, $user, $pass, $dbname);

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
    echo "Database connection failed.";
} else {
    echo "Database connected successfully.";
}
?>
