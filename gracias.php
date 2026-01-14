<?php
$total = $_GET['total'] ?? 0.00;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pago Confirmado</title>
</head>
<body>
  <h2>¡Gracias por tu compra!</h2>
  <p>Tu pago por $<?= number_format($total, 2) ?> ha sido registrado exitosamente.</p>
  <a href="comprar.php">Volver a la tienda</a>
</body>
</html>
