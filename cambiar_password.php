<?php
session_start();
require 'conexion.php';

$id = $_SESSION['usuario_id'];
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "UPDATE usuarios SET password = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $pass, $id);
$stmt->execute();

header("Location: perfil_usuario.php");
exit;
