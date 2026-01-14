<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
// 1. Conexión a la base de datos (ajusta con tus datos)
$conexion = new mysqli("localhost", "root", "", "sistema_login");

// Verifica conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// 2. Obtener y sanitizar datos del formulario
$nombre = $conexion->real_escape_string($_POST['nombre']);
$apellido = $conexion->real_escape_string($_POST['apellido']);
$email = $conexion->real_escape_string($_POST['email']);
$mensaje = $conexion->real_escape_string($_POST['mensaje']);

// 3. Insertar en la base de datos
$sql = "INSERT INTO contacto (nombre, apellido, email, mensaje) 
        VALUES ('$nombre', '$apellido', '$email', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "<script>alert('Mensaje enviado con éxito'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>

    <style>
        body{
            background-color: #b5e6df;
        }
        </style>
</body>
</html>
