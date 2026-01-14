<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

/* =========================
   OBTENER DATOS DEL PERFIL - VERSIÓN SEGURA
   ========================= */
// Primero solo datos básicos del usuario
$sql_usuario = "SELECT username, rol FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql_usuario);

if ($stmt) {
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
} else {
    die("Error en consulta de usuario: " . $conn->error);
}

// Intentar obtener datos del cliente si existe la relación
$cliente = null;
$sql_cliente = "SELECT c.nombre, c.apellido, c.email, c.telefono, c.direccion, c.fecha_registro 
                FROM clientes c 
                INNER JOIN usuarios u ON c.clientes_id = u.id 
                WHERE u.id = ?";

$stmt2 = $conn->prepare($sql_cliente);
if ($stmt2) {
    $stmt2->bind_param("i", $usuario_id);
    $stmt2->execute();
    $cliente = $stmt2->get_result()->fetch_assoc();
}
// Si falla, no hacemos nada - $cliente seguirá siendo null

/* =========================
   OBTENER HISTORIAL FACTURAS
   ========================= */
$facturas = null;
$sql_facturas = "SELECT id, fecha_emision, total, forma_pago, metodo_pago 
                 FROM facturas 
                 WHERE usuarios_id = ? 
                 ORDER BY fecha_emision DESC";

$stmt3 = $conn->prepare($sql_facturas);
if ($stmt3) {
    $stmt3->bind_param("i", $usuario_id);
    $stmt3->execute();
    $facturas = $stmt3->get_result();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .perfil-container {
            width: 80%;
            margin: auto;
            background: #f9f9f9;
            padding: 25px;
            border-radius: 10px;
            margin-top: 40px;
        }
        h2, h3 {
            text-align: center;
        }
        .perfil-datos p {
            font-size: 18px;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #b5e6df;
        }
        .btn {
            padding: 8px 14px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .cerrar {
            display: inline;
            background: crimson;
            float: left;
            margin-left:80px;
            background-color: blue;
        }
        .inicio {
            display:inline;
            background: crimson;
            float: right;
        }
        .info {
            color: #856404;
            background: #fff3cd;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="perfil-container">

<a  class="btn inicio"href="logout.php">Cerrar sesión</a>    
<a style="" class="btn cerrar" href="comprar.php">Inicio</a>

    <h2>Perfil de Usuario</h2>

    <?php if ($usuario): ?>
        <div class="perfil-datos">
            <p><strong>Usuario:</strong> <?= htmlspecialchars($usuario['username']) ?></p>
            <p><strong>Rol:</strong> <?= htmlspecialchars($usuario['rol']) ?></p>
            
            <?php if ($cliente): ?>
                <p><strong>Nombre:</strong> <?= htmlspecialchars($cliente['nombre'] . " " . $cliente['apellido']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($cliente['email']) ?></p>
                <p><strong>Teléfono:</strong> <?= htmlspecialchars($cliente['telefono']) ?></p>
                <p><strong>Dirección:</strong> <?= htmlspecialchars($cliente['direccion']) ?></p>
                <p><strong>Fecha de registro:</strong> <?= htmlspecialchars($cliente['fecha_registro']) ?></p>
            <?php else: ?>
                <div class="info">
                    <p>Información adicional del cliente no disponible.</p>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p>No se encontró información del usuario.</p>
    <?php endif; ?>

    <h3>Historial de Facturas</h3>

    <?php if ($facturas && $facturas->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Forma de pago</th>
                    <th>Método</th>
                    <th>Ver</th>
                    <th>PDF</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($f = $facturas->fetch_assoc()): ?>
                    <tr>
                        <td><?= $f['id'] ?></td>
                        <td><?= $f['fecha_emision'] ?></td>
                        <td>$<?= number_format($f['total'], 2) ?></td>
                        <td><?= htmlspecialchars($f['forma_pago']) ?></td>
                        <td><?= htmlspecialchars($f['metodo_pago']) ?></td>
                        <td><a class="btn" href="ver_factura.php?id=<?= $f['id'] ?>">Ver</a></td>
                        <td><a class="btn" href="descargar_factura.php?id=<?= $f['id'] ?>">PDF</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay facturas registradas.</p>
    <?php endif; ?>

</div>

</body>
</html>