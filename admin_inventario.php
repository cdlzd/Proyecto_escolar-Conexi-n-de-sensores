<?php
session_start();
require 'conexion.php';

// Verificar que sea admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Agregar stock
if ($_POST['action'] ?? '' === 'agregar_stock') {
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];
    
    $sql = "UPDATE productos SET stock = stock + ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $cantidad, $producto_id);
    $stmt->execute();
    
    // Registrar movimiento
    $sql_mov = "INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo, usuario_id) 
                VALUES (?, 'entrada', ?, 'Ajuste manual de stock', ?)";
    $stmt_mov = $conn->prepare($sql_mov);
    $stmt_mov->bind_param("iii", $producto_id, $cantidad, $_SESSION['usuario_id']);
    $stmt_mov->execute();
    
    $_SESSION['success'] = "Stock actualizado correctamente";
}

// Obtener productos
$sql = "SELECT * FROM productos ORDER BY id";
$productos = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Inventario</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #3498db; color: white; }
        .stock-bajo { background: #ffebee; }
        .stock-critico { background: #ffcdd2; color: #c62828; }
        .form-inline { display: inline; }
    </style>
</head>
<body>
    <h2>📦 Administración de Inventario</h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php while($producto = $productos->fetch_assoc()): 
            $clase_stock = '';
            if ($producto['stock'] == 0) $clase_stock = 'stock-critico';
            elseif ($producto['stock'] <= 3) $clase_stock = 'stock-bajo';
        ?>
        <tr class="<?= $clase_stock ?>">
            <td><?= $producto['id'] ?></td>
            <td><?= $producto['nombre'] ?></td>
            <td>$<?= number_format($producto['precio'], 2) ?></td>
            <td><?= $producto['stock'] ?></td>
            <td>
                <?php if ($producto['stock'] == 0): ?>
                    ❌ Agotado
                <?php elseif ($producto['stock'] <= 3): ?>
                    ⚠️ Stock bajo
                <?php else: ?>
                    ✅ Disponible
                <?php endif; ?>
            </td>
            <td>
                <form class="form-inline" method="POST">
                    <input type="hidden" name="action" value="agregar_stock">
                    <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                    <input type="number" name="cantidad" min="1" max="100" value="1" style="width: 60px;">
                    <button type="submit">➕ Agregar Stock</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="admin_dashboard.php">← Volver a administracion</a>
</body>
</html>