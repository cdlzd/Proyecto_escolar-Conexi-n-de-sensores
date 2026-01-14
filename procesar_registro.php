<?php
require "conexion.php"; // tu conexión a BD

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$username = $_POST['username'];
$password = $_POST['password'];
$rol = $_POST['rol'];

// 1️⃣ Insertar en CLIENTES
$sql_cliente = "INSERT INTO clientes (nombre, apellido, email, telefono, direccion, fecha_registro, referencia)
VALUES (?, ?, ?, ?, ?, NOW(), 'Web')";

$stmt = $conn->prepare($sql_cliente);
$stmt->bind_param("sssss", $nombre, $apellido, $email, $telefono, $direccion);
$stmt->execute();

$cliente_id = $stmt->insert_id; // obtenemos el ID del cliente creado

// 2️⃣ Insertar en USUARIOS
$sql_usuario = "INSERT INTO usuarios (cliente_id, username, password, rol)
VALUES (?, ?, ?, ?)";

$stmt2 = $conn->prepare($sql_usuario);
$stmt2->bind_param("isss", $cliente_id, $username, $password, $rol);
$stmt2->execute();

header("Location: login.php");
exit;
?>
