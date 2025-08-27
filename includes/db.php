<?php


require_once 'config.php';

$host="127.0.0.1";
$port=3306;
$socket="";
$user="root";
$password="";
$dbname="seothing_db";

$con = new mysqli($host, $user, $password, $dbname, $port, $socket)
or die ('Could not connect to the database server' . mysqli_connect_error());

//$con->close();

$result = $con->query("SELECT * FROM users");

if ($result === false) {
    die('Query error:' . $con->error);
}

// Fetch all rows as associative array
$rows = $result->fetch_all(MYSQLI_ASSOC);





