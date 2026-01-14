<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

// Obtener factura
$sql = "SELECT f.*, c.nombre, c.apellido 
        FROM facturas f
        LEFT JOIN clientes c ON f.clientes_id = c.clientes_id
        WHERE f.id = ? AND f.usuarios_id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error en consulta: " . $conn->error);
}

$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
$factura = $stmt->get_result()->fetch_assoc();

if (!$factura) {
    die("Factura no encontrada o no tienes permisos.");
}

// Obtener detalles
$sql_det = "SELECT * FROM detalle_factura WHERE factura_id = ?";
$stmt_det = $conn->prepare($sql_det);
if ($stmt_det === false) {
    die("Error en consulta de detalles: " . $conn->error);
}

$stmt_det->bind_param("i", $id);
$stmt_det->execute();
$detalles = $stmt_det->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #<?= $factura['id'] ?></title>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .factura-pdf, .factura-pdf * {
                visibility: visible;
            }
            .factura-pdf {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .factura-pdf {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 28px;
        }
        
        .header h2 {
            color: #7f8c8d;
            margin: 5px 0;
            font-size: 18px;
        }
        
        .info-section {
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .info-section h3 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            margin-top: 0;
        }
        
        .datos-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .datos-emisor, .datos-receptor {
            padding: 15px;
            background: #ecf0f1;
            border-radius: 8px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        th {
            background: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }
        
        .total-row {
            background: #2ecc71;
            color: white;
            font-weight: bold;
        }
        
        .subtotal-row {
            background: #f8f9fa;
        }
        
        .iva-row {
            background: #f1f8e9;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
            font-weight: bold;
        }
        
        .btn.print {
            background: #2ecc71;
        }
        
        .btn.back {
            background: #95a5a6;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .fecha {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .estado {
            display: inline-block;
            padding: 5px 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #bdc3c7;
            text-align: center;
            color: #7f8c8d;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="no-print text-center" style="margin-bottom: 20px;">
        <button onclick="window.print()" class="btn print">🖨️ Imprimir Factura</button>
        <a href="ver_factura.php?id=<?= $id ?>" class="btn back">← Volver</a>
    </div>

    <div class="factura-pdf">
        <!-- Encabezado -->
        <div class="header">
            <h1>INNOVAGE TECHNOLOGY</h1>
            <h2>FACTURA #<?= str_pad($factura['id'], 6, '0', STR_PAD_LEFT) ?></h2>
            <p class="fecha">Fecha de emisión: <?= date('d/m/Y H:i', strtotime($factura['fecha_emision'])) ?></p>
            <span class="estado">COMPLETADA</span>
        </div>

        <!-- Datos del Emisor y Receptor -->
        <div class="datos-grid">
            <div class="datos-emisor">
                <h3>📋 DATOS DEL EMISOR</h3>
                <p><strong>Nombre:</strong><br><?= htmlspecialchars($factura['nombre_emisor']) ?></p>
                <p><strong>RFC:</strong><br><?= htmlspecialchars($factura['rfc_emisor']) ?></p>
                <p><strong>Régimen Fiscal:</strong><br><?= htmlspecialchars($factura['regimen_emisor']) ?></p>
            </div>
            
            <div class="datos-receptor">
                <h3>👤 DATOS DEL RECEPTOR</h3>
                <p><strong>Nombre:</strong><br><?= htmlspecialchars($factura['nombre_receptor']) ?></p>
                <p><strong>RFC:</strong><br><?= htmlspecialchars($factura['rfc_receptor']) ?></p>
                <p><strong>Uso CFDI:</strong><br><?= htmlspecialchars($factura['uso_cfdi']) ?></p>
            </div>
        </div>

        <!-- Detalles de productos -->
        <div class="info-section">
            <h3>📦 DETALLE DE PRODUCTOS/SERVICIOS</h3>
            <table>
                <thead>
                    <tr>
                        <th>Descripción</th>
                        <th width="80">Cantidad</th>
                        <th width="120">Precio Unitario</th>
                        <th width="120">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detalles->num_rows > 0): ?>
                        <?php while($row = $detalles->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['descripcion']) ?></td>
                            <td><?= $row['cantidad'] ?></td>
                            <td class="text-right">$<?= number_format($row['precio_unitario'], 2) ?></td>
                            <td class="text-right">$<?= number_format($row['importe'], 2) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #666;">
                                No hay detalles de productos registrados
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Totales -->
        <div class="info-section">
            <h3>💰 TOTALES</h3>
            <table>
                <tr class="subtotal-row">
                    <td colspan="3" class="text-right"><strong>SUBTOTAL</strong></td>
                    <td class="text-right"><strong>$<?= number_format($factura['subtotal'], 2) ?></strong></td>
                </tr>
                <tr class="iva-row">
                    <td colspan="3" class="text-right"><strong>IVA (16%)</strong></td>
                    <td class="text-right"><strong>$<?= number_format($factura['iva'], 2) ?></strong></td>
                </tr>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>$<?= number_format($factura['total'], 2) ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- Información de pago -->
        <div class="info-section">
            <h3>💳 INFORMACIÓN DE PAGO</h3>
            <p><strong>Forma de pago:</strong> <?= $factura['forma_pago'] ?></p>
            <p><strong>Método de pago:</strong> <?= $factura['metodo_pago'] ?></p>
            <p><strong>Lugar de expedición:</strong> <?= $factura['lugar_expedicion'] ?></p>
        </div>

        <!-- Pie de página -->
        <div class="footer">
            <p>Este documento es una representación impresa de un CFDI</p>
            <p>Generado el: <?= date('d/m/Y H:i:s') ?></p>
            <p>InnovAge Technology - Sistema de Facturación Electrónica</p>
        </div>
    </div>

    <script>
        // Auto-imprimir si se solicita
        <?php if (isset($_GET['print']) && $_GET['print'] == '1'): ?>
        window.onload = function() {
            window.print();
        }
        <?php endif; ?>
    </script>
</body>
</html>