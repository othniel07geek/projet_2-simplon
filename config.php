<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "buzz_events";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
?>
