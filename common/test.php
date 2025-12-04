<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once "db_config.php";

$reflection = new ReflectionClass('SimpleDBConfig');
$primary = $reflection->getStaticPropertyValue('primary_db');
$user = $reflection->getStaticPropertyValue('username');
$pass = $reflection->getStaticPropertyValue('passwd');

$conn = new mysqli("localhost", $user, $pass, $primary);

if ($conn->connect_error) {
    echo "database not connected" . $conn->connect_error;
} else {
    echo "Database connected";
};



// $reflection = new ReflectionClass('SimpleDBConfig');
// $primary = $reflection->getStaticPropertyValue('primary_db');
// $user = $reflection->getStaticPropertyValue('username');
// $pass = $reflection->getStaticPropertyValue('passwd');

// $conn = new mysqli("localhost", $user, $pass, $primary);

// if ($conn->connect_error) {
//     echo "❌ Database Not Connected: " . $conn->connect_error;
// } else {
//     echo "✅ Database Connected Successfully!";
// }
