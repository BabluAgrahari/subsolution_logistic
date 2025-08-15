<?php
error_reporting(0);
ini_set("display_errors",0);
session_start();
// Database credentials
$host = 'localhost';          // Database host (typically 'localhost' for local development)
$dbname = 'shipsub_calc';    // Your database name
$username = 'shipsub_calc';  // Your MySQL username
$password = 'RZzT0UVub8ts';  // Your MySQL password

try {
    // Set the DSN (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8"; // MySQL specific DSN

    // Create a PDO instance
    $pdo = new PDO($dsn, $username, $password);

    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optionally: Set the default fetch mode to FETCH_ASSOC for associative arrays
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Handle connection error
    echo "Connection failed: " . $e->getMessage();
}
?>
