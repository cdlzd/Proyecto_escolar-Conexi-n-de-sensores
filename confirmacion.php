
<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "sistema_login");

// Verifica la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Asegúrate de que hay un cliente logueado
if (!isset($_SESSION['cliente_id'])) {
    die("Error: cliente no identificado.");
}

$cliente_id = $_SESSION['cliente_id'];
$total = 0;

// Calcular total
if (!empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * ($item['cantidad'] ?? 1);
    }

    // Insertar pedido
    $conexion->query("INSERT INTO pedidos (cliente_id, total, fecha) VALUES ($cliente_id, $total, NOW())");
    $pedido_id = $conexion->insert_id; // Obtener el ID del nuevo pedido

    // Insertar detalles del pedido
    foreach ($_SESSION['carrito'] as $item) {
        $producto_id = $item['id'];
        $cantidad = $item['cantidad'] ?? 1;
        $precio = $item['precio'];
        
        $conexion->query("INSERT INTO pedido_detalles (pedido_id, producto_id, cantidad, precio) 
                          VALUES ($pedido_id, $producto_id, $cantidad, $precio)");
    }

    // Limpiar carrito
    unset($_SESSION['carrito']);
} else {
    die("Carrito vacío. No se puede registrar el pedido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pago confirmado</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="confirmacion">
    <h2>¡Gracias por tu compra!</h2>
    <p><strong>Tu pago por</strong> $<?= number_format($total, 2) ?> ha sido procesado con éxito.</p>

    <a href="comprar.php"><button>Regresar</button></a>
  </div>
</body>
</html>


