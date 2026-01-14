<?php
session_start();

/* 1) TOTAL ------------------------------------------------------------ */
$total = isset($_GET['total'])
         ? floatval($_GET['total'])
         : 0.00;

if ($total <= 0) {
    header('Location: carrito.php');
    exit;
}

/* 2) GENERAR REFERENCIA ---------------------------------------------- */
$fecha   = date('Y-m-d');
$refBase = date('Ymd');
$rand    = str_pad(rand(0, 9999), 6, '0', STR_PAD_LEFT);
$referencia = $refBase . '-' . $rand;

/* 3) Guardar la referencia en sesión --------------------------------- */
$_SESSION['ultima_referencia'] = [
    'codigo' => $referencia,
    'monto'  => $total,
    'fecha'  => $fecha
];

// NOTA: Ya no vaciamos el carrito aquí, lo haremos después de confirmar el pago
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Referencia de Pago</title>
    <style>
        body  { font-family: Arial, sans-serif; background:#e6f5f3; }
        .card { max-width: 500px; margin:40px auto; background:#fff;
                border-radius:8px; padding:30px; box-shadow:0 0 10px #999; }
        h2   { text-align:center; }
        .ref { font-size:1.4rem; font-weight:bold; color:#006666; }
        .btn, .btn-listo {
            display:block; width:100%; margin-top:15px; text-align:center;
            background:#008c8c; color:#fff; padding:10px; border-radius:5px;
            text-decoration:none; border:none; cursor:pointer;
        }
        .btn:hover, .btn-listo:hover { background:#006666; }
    </style>
</head>
<body>

<div class="card">
    <h2>Referencia de Pago Generada</h2>

    <p><strong>Fecha:</strong> <?= htmlspecialchars($fecha) ?></p>
    <p><strong>Monto a pagar:</strong> $<?= number_format($total, 2) ?> MX</p>
    <p><strong>Número de cuenta:</strong> 234 3451 3452</p>
    <p><strong>Cuenta CLABE:</strong> 1234 1235 8954 1515 7754</p>
    <p><strong>Referencia:</strong><br>
       <span class="ref"><?= htmlspecialchars($referencia) ?></span></p>

    <hr>

    <p>Realiza tu depósito o transferencia con esta referencia.</p>

    <!-- Botón para volver -->
    <a class="btn" href="comprar.php">Volver a la tienda</a>

    <!-- Botón para confirmar el pago -->
    <form method="POST" action="confirmar_pago.php">
        <input type="hidden" name="referencia" value="<?= htmlspecialchars($referencia) ?>">
        <input type="hidden" name="total" value="<?= htmlspecialchars($total) ?>">
        <button type="submit" class="btn-listo">Listo</button>
    </form>
</div>

</body>
</html>

