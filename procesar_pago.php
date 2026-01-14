<?php
session_start();
require 'conexion.php';

// Validar que hay carrito
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    die("Error: No hay productos en el carrito");
}

// Procesar datos del pago...
$nombre = $_POST['nombre'] ?? '';
$tarjeta = $_POST['tarjeta_real'] ?? '';
// ... (tu código de procesamiento de pago)

// ✅ DESPUÉS DE PROCESAR EL PAGO EXITOSAMENTE, ACTUALIZAR STOCK:
foreach ($_SESSION['carrito'] as $producto_carrito) {
    $producto_id = $producto_carrito['id'];
    $cantidad_vendida = $producto_carrito['cantidad'];
    
    // Restar del stock
    $sql_actualizar_stock = "UPDATE productos SET stock = stock - ? WHERE id = ?";
    $stmt_stock = $conn->prepare($sql_actualizar_stock);
    
    if ($stmt_stock) {
        $stmt_stock->bind_param("ii", $cantidad_vendida, $producto_id);
        $stmt_stock->execute();
        
        // Registrar movimiento en inventario
        $sql_movimiento = "INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo, usuario_id) 
                           VALUES (?, 'salida', ?, 'Venta procesada', ?)";
        $stmt_mov = $conn->prepare($sql_movimiento);
        if ($stmt_mov) {
            $stmt_mov->bind_param("iii", $producto_id, $cantidad_vendida, $_SESSION['usuario_id']);
            $stmt_mov->execute();
        }
    }
}

// Limpiar carrito
unset($_SESSION['carrito']);

echo "<script>alert('Pedido registrado correctamente.'); window.location='comprar.php';</script>";
?>
