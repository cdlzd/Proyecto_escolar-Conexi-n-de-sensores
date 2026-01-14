<?php
session_start();
require 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['id'] ?? '';
    $cantidad = $_POST['cantidad'] ?? 1;
    
    // Validar que el producto existe y tiene stock
    $sql = "SELECT id, nombre, precio, stock FROM productos WHERE id = ? AND activo = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();
    
    if (!$producto) {
        $_SESSION['error'] = "Producto no disponible";
        header("Location: comprar.php");
        exit;
    }
    
    // Verificar stock disponible
    if ($producto['stock'] < $cantidad) {
        $_SESSION['error'] = "Stock insuficiente. Solo quedan {$producto['stock']} unidades";
        header("Location: comprar.php");
        exit;
    }
    
    // Inicializar carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    // Verificar si el producto ya está en el carrito
    $encontrado = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id'] == $producto_id) {
            $nueva_cantidad = $item['cantidad'] + $cantidad;
            
            // Verificar stock nuevamente con la nueva cantidad
            if ($producto['stock'] < $nueva_cantidad) {
                $_SESSION['error'] = "No hay suficiente stock. Máximo disponible: {$producto['stock']}";
                header("Location: comprar.php");
                exit;
            }
            
            $item['cantidad'] = $nueva_cantidad;
            $encontrado = true;
            break;
        }
    }
    
    // Si no está en el carrito, agregarlo
    if (!$encontrado) {
        $_SESSION['carrito'][] = [
            'id' => $producto['id'],
            'producto' => $producto['nombre'],
            'precio' => $producto['precio'],
            'cantidad' => $cantidad
        ];
    }
    
    $_SESSION['success'] = "Producto agregado al carrito";
    header("Location: comprar.php");
    exit;
}
?>
