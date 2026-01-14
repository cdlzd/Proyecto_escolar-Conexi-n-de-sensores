<?php
session_start();
require 'conexion.php';

// Validar usuario y carrito
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// SOLUCIÓN: Usar el usuario_id real en usuarios_id
// Y crear un cliente temporal si es necesario
$cliente_id = $usuario_id; // Por defecto, usar el mismo ID

// Verificar si existe un cliente con este ID, si no, crearlo
$sql_check_cliente = "SELECT clientes_id FROM clientes WHERE clientes_id = ?";
$stmt_check = $conn->prepare($sql_check_cliente);
if ($stmt_check) {
    $stmt_check->bind_param("i", $cliente_id);
    $stmt_check->execute();
    $cliente_existente = $stmt_check->get_result()->fetch_assoc();
    
    if (!$cliente_existente) {
        // Crear cliente automáticamente
        $sql_crear_cliente = "INSERT INTO clientes (clientes_id, nombre, apellido, email, referencia) 
                              VALUES (?, 'Cliente', 'Auto', 'cliente@ejemplo.com', CONCAT('auto-', ?))";
        $stmt_crear = $conn->prepare($sql_crear_cliente);
        if ($stmt_crear) {
            $stmt_crear->bind_param("ii", $cliente_id, $usuario_id);
            $stmt_crear->execute();
        }
    }
}

// Calcular totales del carrito
$subtotal = 0;
$carrito_detalle = [];

foreach ($_SESSION['carrito'] as $producto) {
    $precio = $producto['precio'] ?? 0;
    $cantidad = $producto['cantidad'] ?? 1;
    $nombre = $producto['producto'] ?? 'Producto sin nombre';
    
    $importe = $precio * $cantidad;
    $subtotal += $importe;
    
    $carrito_detalle[] = [
        'id' => $producto['id'], // ✅ IMPORTANTE: Guardar el ID para el stock
        'descripcion' => $nombre,
        'cantidad' => $cantidad,
        'precio' => $precio,
        'importe' => $importe
    ];
}

$iva = $subtotal * 0.16;
$total = $subtotal + $iva;

// Insertar factura - USAR usuario_id REAL en usuarios_id
$sql_factura = "INSERT INTO facturas (
    nombre_emisor, rfc_emisor, regimen_emisor,
    nombre_receptor, rfc_receptor, uso_cfdi, 
    fecha_emision, lugar_expedicion, forma_pago, 
    metodo_pago, subtotal, iva, total,
    usuarios_id, clientes_id
) VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql_factura);
if ($stmt === false) {
    die("Error preparando inserción de factura: " . $conn->error);
}

// Preparar datos del formulario
$emisor_nombre = $_POST['emisor_nombre'] ?? '';
$emisor_rfc = $_POST['emisor_rfc'] ?? '';
$emisor_regimen = $_POST['emisor_regimen'] ?? '601';
$receptor_nombre = $_POST['receptor_nombre'] ?? '';
$receptor_rfc = $_POST['receptor_rfc'] ?? '';
$cfdi_uso = $_POST['cfdi_uso'] ?? 'G01';
$lugar_expedicion = $_POST['lugar_expedicion'] ?? '';
$forma_pago = $_POST['forma_pago'] ?? '01';
$metodo_pago = $_POST['metodo_pago'] ?? 'PUE';

// USAR usuario_id REAL en ambos campos
$stmt->bind_param(
    "ssssssssdddiii",
    $emisor_nombre,
    $emisor_rfc,
    $emisor_regimen,
    $receptor_nombre,
    $receptor_rfc,
    $cfdi_uso,
    $lugar_expedicion,
    $forma_pago,
    $metodo_pago,
    $subtotal,
    $iva,
    $total,
    $usuario_id,    // usuarios_id = tu ID real
    $cliente_id     // clientes_id = mismo que tu ID
);

if ($stmt->execute()) {
    $factura_id = $conn->insert_id;
    
    // Insertar detalles
    $sql_detalle = "INSERT INTO detalle_factura (factura_id, descripcion, cantidad, precio_unitario, importe) VALUES (?, ?, ?, ?, ?)";
    $stmt_detalle = $conn->prepare($sql_detalle);
    
    if ($stmt_detalle === false) {
        die("Error preparando inserción de detalles: " . $conn->error);
    }
    
    foreach ($carrito_detalle as $detalle) {
        $stmt_detalle->bind_param(
            "isidd",
            $factura_id,
            $detalle['descripcion'],
            $detalle['cantidad'],
            $detalle['precio'],
            $detalle['importe']
        );
        
        if (!$stmt_detalle->execute()) {
            die("Error insertando detalle: " . $stmt_detalle->error);
        }
    }
    
    // ✅ NUEVO: ACTUALIZAR STOCK DE PRODUCTOS
    echo "<h3>Actualizando stock...</h3>";
    foreach ($_SESSION['carrito'] as $producto_carrito) {
        $producto_id = $producto_carrito['id'];
        $cantidad_vendida = $producto_carrito['cantidad'];
        
        echo "Producto ID: $producto_id, Cantidad: $cantidad_vendida<br>";
        
        // Restar del stock
        $sql_actualizar_stock = "UPDATE productos SET stock = stock - ? WHERE id = ?";
        $stmt_stock = $conn->prepare($sql_actualizar_stock);
        
        if ($stmt_stock === false) {
            die("Error preparando actualización de stock: " . $conn->error);
        }
        
        $stmt_stock->bind_param("ii", $cantidad_vendida, $producto_id);
        
        if ($stmt_stock->execute()) {
            echo "✅ Stock actualizado para producto $producto_id<br>";
            
            // ✅ OPCIONAL: Registrar movimiento en inventario
            $sql_movimiento = "INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo, usuario_id) 
                               VALUES (?, 'salida', ?, 'Venta - Factura #$factura_id', ?)";
            $stmt_movimiento = $conn->prepare($sql_movimiento);
            
            if ($stmt_movimiento) {
                $stmt_movimiento->bind_param("iii", $producto_id, $cantidad_vendida, $usuario_id);
                if ($stmt_movimiento->execute()) {
                    echo "✅ Movimiento registrado<br>";
                }
            }
        } else {
            echo "❌ Error actualizando stock: " . $stmt_stock->error . "<br>";
        }
    }
    
    // Limpiar carrito
    unset($_SESSION['carrito']);
    
    // Redirigir a ver factura
    echo "<p>Redirigiendo a la factura...</p>";
    header("Location: ver_factura.php?id=" . $factura_id);
    exit;
    
} else {
    die("Error al generar factura: " . $stmt->error);
}
?>