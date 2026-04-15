<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistema_laboratorio_cren"; // usa el nombre exacto de tu SQL

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>