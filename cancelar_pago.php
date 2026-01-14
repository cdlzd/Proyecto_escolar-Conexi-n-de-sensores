<?php
session_start();
unset($_SESSION['carrito']); // Vacía el carrito
header('Location: comprar.php'); // Redirige a la página de compra
exit;
?>
