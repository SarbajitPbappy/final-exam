<?php
    $host = "localhost";
    $db_name = "nextgrid_db";
    $usr = "root";
    $pass = "root1234";
    $conn = new mysqli($host,$usr,$pass);
    if($conn->connect_error){
        die("Connection Failed".mysqli_connect_error());
    }
    $conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
    $conn->select_db($db_name);
    $conn->query("
        CREATE TABLE IF NOT EXISTS campaign (
            voucher_id VARCHAR(50),
            full_name VARCHAR(100),
            voucher_date DATE,
            nid BIGINT,
            mobile VARCHAR(15),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
?>