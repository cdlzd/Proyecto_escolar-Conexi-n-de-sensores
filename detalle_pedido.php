<?php
$conexion = new mysqli("localhost", "root", "", "sistema_login");

$id = $_GET['id'];
$sql = "SELECT * FROM pedido_detalles WHERE pedido_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Pedido</title>
    <link rel="stylesheet" href="pedidos.css">
<head>
    
</head>
<body>
    <h2>Detalles del Pedido #<?= htmlspecialchars($id) ?></h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['producto'] ?></td>
                    <td>$<?= number_format($row['precio'], 2) ?></td>
                    <td><?= $row['cantidad'] ?></td>
                    <td>$<?= number_format($row['subtotal'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php"><button>Regresar</button></a>
    <style>
        body{
            background-color: #b5e6df;
            padding: 10px 20px;
        }
        </style>
</body>
</html>
