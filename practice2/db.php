<?php
include "mysql.sql";
$host = "localhost";
$user = "root";
$pass = "root1234";
$db   = "squid_game";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>