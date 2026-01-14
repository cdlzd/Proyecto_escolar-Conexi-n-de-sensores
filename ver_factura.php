<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Factura no válida");
}

$id = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

// CONSULTA SIMPLIFICADA - Solo verificar usuarios_id
$sql = "SELECT f.*, c.nombre, c.apellido 
        FROM facturas f
        LEFT JOIN clientes c ON f.clientes_id = c.clientes_id
        WHERE f.id = ? AND f.usuarios_id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error en la consulta: " . $conn->error);
}

$stmt->bind_param("ii", $id, $usuario_id);
if (!$stmt->execute()) {
    die("Error ejecutando consulta: " . $stmt->error);
}

$factura = $stmt->get_result()->fetch_assoc();

if (!$factura) {
    die("Factura no encontrada o no tienes permisos para verla.");
}

// Obtener detalles
$sql_det = "SELECT * FROM detalle_factura WHERE factura_id = ?";
$stmt_det = $conn->prepare($sql_det);

if ($stmt_det === false) {
    die("Error en consulta de detalles: " . $conn->error);
}

$stmt_det->bind_param("i", $id);
if (!$stmt_det->execute()) {
    die("Error ejecutando consulta de detalles: " . $stmt_det->error);
}

$detalles = $stmt_det->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Factura #<?= $factura['id'] ?></title>
<style>
/* Mantén el mismo CSS que antes */
</style>
</head>
<body>

<div class="factura">
    <div class="encabezado">
        <div>
            <h2>FACTURA #<?= str_pad($factura['id'], 6, '0', STR_PAD_LEFT) ?></h2>
            <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($factura['fecha_emision'])) ?></p>
        </div>
        <div>
            <span class="estado completada">COMPLETADA</span>
        </div>
    </div>

    <div class="datos-cliente">
        <h3>Datos del Emisor</h3>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($factura['nombre_emisor']) ?></p>
        <p><strong>RFC:</strong> <?= htmlspecialchars($factura['rfc_emisor']) ?></p>
        
        <h3>Datos del Receptor</h3>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($factura['nombre_receptor']) ?></p>
        <p><strong>RFC:</strong> <?= htmlspecialchars($factura['rfc_receptor']) ?></p>
        <p><strong>Uso CFDI:</strong> <?= htmlspecialchars($factura['uso_cfdi']) ?></p>
    </div>

    <h3>Detalle de Productos/Servicios</h3>

    <table>
        <tr>
            <th>Descripción</th>
            <th width="100">Cantidad</th>
            <th width="120">Precio Unitario</th>
            <th width="120">Importe</th>
        </tr>

        <?php if ($detalles && $detalles->num_rows > 0): ?>
            <?php while($row = $detalles->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td><?= $row['cantidad'] ?></td>
                <td>$<?= number_format($row['precio_unitario'], 2) ?></td>
                <td>$<?= number_format($row['importe'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center; color: #666;">
                    No hay detalles de productos registrados
                </td>
            </tr>
        <?php endif; ?>

        <tr>
            <td colspan="2" rowspan="3"></td>
            <td><strong>Subtotal</strong></td>
            <td>$<?= number_format($factura['subtotal'], 2) ?></td>
        </tr>
        <tr>
            <td><strong>IVA (16%)</strong></td>
            <td>$<?= number_format($factura['iva'], 2) ?></td>
        </tr>
        <tr class="total">
            <td><strong>TOTAL</strong></td>
            <td><strong>$<?= number_format($factura['total'], 2) ?></strong></td>
        </tr>
    </table>

    <div style="margin-top: 20px;">
        <a class="btn volver" href="perfil.php">← Volver al Perfil</a>
        <a class="btn pdf" href="descargar_factura.php?id=<?= $factura['id'] ?>">📄 Descargar PDF</a>
    </div>
</div>

</body>
</html>