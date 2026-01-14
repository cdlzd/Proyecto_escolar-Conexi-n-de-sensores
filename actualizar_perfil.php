<?php
session_start();
require 'conexion.php';

$id = $_SESSION['usuario_id'];

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

$sql = "UPDATE usuarios SET nombre=?, apellido=?, email=?, telefono=?, direccion=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $nombre, $apellido, $email, $telefono, $direccion, $id);
$stmt->execute();

header("Location: perfil_usuario.php");
exit;
