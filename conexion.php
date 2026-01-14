<?php
$host = "localhost";
$user = "root";
$password = ""; // Usa tu contraseña si tiene
$database = "sistema_login"; // cámbialo por el nombre real

$conn = new mysqli($host, $user, $password, $database);

// Verifica conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
