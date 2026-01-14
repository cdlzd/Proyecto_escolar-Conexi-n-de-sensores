<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<?php
$conexion = new mysqli("localhost", "root", "", "sistema_login");

$sql = "SELECT id, nombre, apellido, total, fecha from pedidos ORDER BY fecha DESC";
        /* FROM pedidos p
        JOIN clientes c ON p.cliente_id = c.clientes_id
        ORDER BY p.fecha DESC"; */

$resultado = $conexion->query($sql);
if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Pedidos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<ul class="nav-links">
            
            <li><a style="line-height: 1.1; margin-left: 30%;" href="agregar_cliente.php">Agregar cliente<img style=" margin-top:5px; width: 12%; border-radius:60px;" class="nav_logos" src="imagenes/cliente.jpeg" alt="logo contacto"></a></li>
           <li><a href="admin_inventario.php">Inventario</a></li> 
            <li><a style="line-height: -1.1;" href="index.php">Cerrar sesion </a><img style=" position:relative; margin-top:5px; width: 12%; " class="nav_logos" src="imagenes/login.png" alt="logo login"></li>
        </ul>
        <style>
        header {
        background-color: #b5e6df;
        padding: 10px 20px;
        width: auto;
        height:120px;
        }
        .nav_logos{
            position: ralative;
            align-items: center;
            width: 30%;
            }
            .nav-links{
                font-size: 140%;
                position:relative;
                margin-left:820px;
            }  
            table { width: 90%; margin: auto; border-collapse: collapse; }
            th, td { border: 1px solid #ccc; padding: 10px; }
            th { background-color: #f2f2f2; }
            h2 { text-align: center; }
        </style>
    <br>
    <br>
    <h2>Pedidos Realizados</h2>
    <table>
        <thead>
            <tr>
                <th># Pedido</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Detalles</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nombre'] . ' ' . $row['apellido'] ?></td>
                    <td>$<?= number_format($row['total'], 2) ?></td>
                    <td><?= $row['fecha'] ?></td>
                    <td><a href="detalle_pedido.php?id=<?= $row['id'] ?>">Ver</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

   
</body>
</html>
