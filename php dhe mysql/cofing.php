<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "simple_login";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Lidhja dështoi: " . $conn->connect_error);
}

session_start();
?>
