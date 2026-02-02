<?php

// $database="event_management";
// $servername="localhost";
// $username="root";
// $password="";

$database="np03cs4s250006";
$servername="localhost";
$username="np03cs4s250006";
$password="FQfhY72nv0";



try{
    $conn = new PDO("mysql:host=$servername;dbname=$database;charset=utf8;",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: ". $e->getMessage());
}

?>