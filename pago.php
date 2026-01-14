<?php
session_start();
$total = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pasarela de Pago</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="pago-contenedor">
    <h2>Resumen del pedido</h2>

    <p><strong>Total:</strong> $<?= $total ?></p>

    <h3>Datos de pago</h3>
    <form action="procesar_pago.php" method="post" id="formulario-pago">
 <!-- NOMBRE DEL CLIENTE -->
<label>Nombre del cliente</label>
<input type="text"
       id="nombre"
       name="nombre"
       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
       maxlength="50"
       placeholder="Nombre"
       title="Solo letras y espacios (2‑50 caracteres)"
       required>

<input type="text"
       id="apellido"
       name="apellido"
       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
       maxlength="50"
       placeholder="Apellido"
       title="Solo letras y espacios (2‑50 caracteres)"
       required>

<!-- NOMBRE EN LA TARJETA -->
<label>Nombre en la tarjeta</label>
<input type="text"
       id="nombre_tarjeta"
       name="nombre_tarjeta"
       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
       maxlength="50"
       placeholder="Nombre de la tarjeta"
       title="Solo letras y espacios (2‑50 caracteres)"
       required>

<!-- NUMERO DE TARJETA -->
            <label>Número de tarjeta</label>
            <input type="text"
                id="tarjeta"
                name="tarjeta"
                inputmode="numeric"
                maxlength="19"                          
                placeholder="1111 2222 3333 4444"
                title="16 dígitos en bloques de 4 (1111 2222 3333 4444)"
                required>
            <input type="hidden" 
                name="tarjeta_real" 
                id="tarjeta_real">


        <!-- FECHA DE EXPIRACIÓN (MM/AA) -->
        <label>Fecha de expiración</label>
        <input type="text"
            id="exp"
            name="exp"
            inputmode="numeric"
            pattern="\d{2}/\d{2}"
            maxlength="5"
            placeholder="MM/AA"
            title="Formato MM/AA"
            required>

        <!-- CVV (solo 3 dígitos numéricos) -->
        <label>Código de seguridad (CVV)</label>
        <input type="password"
            id="cvv"
            name="cvv"
            inputmode="numeric"
            pattern="\d{3}" 
            maxlength="3"
            placeholder="***"
            title="3 dígitos numéricos"
            required>
    <button type="submit">Pagar</button>

    <!-- Botón adicional: pagar y generar factura -->
    <button type="submit" formaction="formulario_factura.php">Pagar y generar factura</button>
    </form>
   <!-- BOTONES DE ACCIÓN -->
<div class="acciones-pago">
    

    <a class="btn-cancelar" href="cancelar_pago.php">Cancelar compra</a>
    <a class="btn-volver" href="carrito.php">Volver al carrito</a>
</div>

    <label>
  <input type="checkbox" required>
  Acepto la <a href="politica_devolucion.php" target="_blank">Política de Devolución</a>.
</label>
</div>
<script>
    function soloLetras(e) {
        e.target.value = e.target.value
            .replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ ]+/g, '')
            .replace(/\s{2,}/g, ' ');
    }

    document.getElementById('nombre').addEventListener('input', soloLetras);
    document.getElementById('nombre_tarjeta').addEventListener('input', soloLetras);

    /* ----- Tarjeta - agrupar 4 en 4 ----- */
    const tarjetaInput = document.getElementById('tarjeta');

    tarjetaInput.addEventListener('input', e => {
        // Evita formatear si ya está enmascarado
        if (e.target.value.includes('*')) return;

        // Elimina todo lo que no sea dígito
        let value = e.target.value.replace(/\D/g, '');
        // Máximo 16 números
        value = value.slice(0, 16);
        // Agrupa en bloques de 4
        e.target.value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
    });

    /* ---- Enmascarar tarjeta al salir del input ---- */
    tarjetaInput.addEventListener('blur', e => {
    const valor = e.target.value.replace(/\D/g, '');
    if (valor.length === 16) {
        const ultimos4 = valor.slice(-4);
        e.target.dataset.real = valor;
        e.target.value = '**** **** **** ' + ultimos4;

        // Guardar el número real en el campo oculto
        document.getElementById('tarjeta_real').value = valor;
    }
});


    /* ---- Restaurar número real si vuelve a enfocar ---- */
    tarjetaInput.addEventListener('focus', e => {
        const real = e.target.dataset.real;
        if (real) {
            e.target.value = real.replace(/(\d{4})(?=\d)/g, '$1 ');
        }
    });

    /* ----- Expiración - autoponer '/' después de 2 dígitos ----- */
    const expInput = document.getElementById('exp');
    expInput.addEventListener('input', e => {
        let value = e.target.value.replace(/\D/g, '').slice(0, 4);
        if (value.length > 2) value = value.slice(0, 2) + '/' + value.slice(2);
        e.target.value = value;
    });

    /* ----- Limitar CVV a solo números ----- */
    const cvvInput = document.getElementById('cvv');
    cvvInput.addEventListener('input', e => {
        let value = e.target.value.replace(/\D/g, '').slice(0, 3);
        e.target.value = value;
    });
</script>

    <style>         
            .acciones-pago {
                margin-top: 20px;
                display: flex;
                gap: 15px;
            }

            .btn-cancelar,
            .btn-volver {
                display: inline-block;
                padding: 8px 16px;
                border-radius: 4px;
                text-decoration: none;
                font-weight: bold;
            }

            .btn-cancelar { background:#c44; color:#fff; }
            .btn-volver   { background:#888; color:#fff; }

            .btn-cancelar:hover { background:#a22; }
            .btn-volver:hover   { background:#666; }

        </style>

</body>
</html>
