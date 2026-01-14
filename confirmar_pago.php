<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrito.php');
    exit;
}

$carrito = $_SESSION['carrito'] ?? [];
if (empty($carrito)) {
    echo "<script>alert('Tu carrito está vacío.'); window.location='carrito.php';</script>";
    exit;
}

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "sistema_login");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Capturar datos del formulario
$nombre    = $_POST['nombre'] ?? '';
$apellido  = $_POST['apellido'] ?? '';
$nombre_tarjeta = $_POST['nombre_tarjeta'] ?? '';
$tarjeta   = $_POST['tarjeta'] ?? '';
$exp       = $_POST['exp'] ?? '';
$cvv       = $_POST['cvv'] ?? '';

// Validación básica
if (empty($nombre) || empty($apellido)) {
    echo "<script>alert('Nombre y apellido son obligatorios.'); history.back();</script>";
    exit;
}

// Calcular total
$total = 0;
foreach ($carrito as $item) {
    $cantidad = $item['cantidad'] ?? 1;
    $total += $item['precio'] * $cantidad;
}

// Insertar pedido (nombre y apellido)
$stmt = $conexion->prepare("INSERT INTO pedidos (nombre, apellido, total, fecha) VALUES (?, ?, ?, NOW())");
if (!$stmt) {
    die("Error en prepare(): " . $conexion->error);
}
$stmt->bind_param("ssd", $nombre, $apellido, $total);
$stmt->execute();
$pedido_id = $stmt->insert_id;

// Insertar detalles
$sql_detalle = "INSERT INTO pedido_detalles (pedido_id, producto, precio, cantidad, subtotal) VALUES (?, ?, ?, ?, ?)";
$stmt_detalle = $conexion->prepare($sql_detalle);

foreach ($carrito as $item) {
    $producto  = $item['producto'];
    $precio    = $item['precio'];
    $cantidad  = $item['cantidad'] ?? 1;
    $subtotal  = $precio * $cantidad;

    $stmt_detalle->bind_param("isddi", $pedido_id, $producto, $precio, $cantidad, $subtotal);
    $stmt_detalle->execute();
}

// Limpiar carrito
unset($_SESSION['carrito']);

echo "<script>alert('Pedido registrado correctamente.'); window.location='index.php';</script>";
?>