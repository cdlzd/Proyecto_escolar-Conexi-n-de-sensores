<?php
header('Content-Type: application/json');

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sensores";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "Conexión fallida: " . $conn->connect_error]));
}

// Obtener los datos más recientes de la tabla
t$sql = "SELECT * FROM datos_caidas ORDER BY time DESC LIMIT 10";
$result = $conn->query($sql);

datos = [];
while ($row = $result->fetch_assoc()) {
    $datos[] = $row;
}
$conn->close();

echo json_encode($datos);
?>
