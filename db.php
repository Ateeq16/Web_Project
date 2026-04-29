<?php
$host = "sql100.infinityfree.com";
$user = "if0_41775015";         // your DB user
$password = "Ateeq123456789";         // your DB pass
$dbname = "if0_41775015_fitness_booking";

 
$conn = new mysqli("sql100.infinityfree.com", "if0_41775015", "Ateeq123456789", "if0_41775015_fitness_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

