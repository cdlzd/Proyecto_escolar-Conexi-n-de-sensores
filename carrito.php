<?php
session_start();
$carrito = $_SESSION['carrito'] ?? []; // Recupera el carrito desde la sesión
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu carrito</title>
</head>
<body>

<nav>
    <div style="display:inline-block; width: auto;" class="logo">
        <div class="log">
            <a href="comprar.php"> 
                <img style="width:55px; padding:5px; margin-left:-10px;"src="imagenes/back.png" alt="logo regresar">      
            </a>    
            <img src="imagenes/logotipo.jpg" alt="logo">
            <h1 class="tittle_1">InnovAge Technology 01</h1>
        </div>
    </div> 
    <ul class="nav-links">
            <!---<li style="position:relative; left: 15%;"><a style="" href="#servicios">Servicios </a><br><img class="nav_logos" src="imagenes/servicios.png" alt="logo servicios"></li>
            <li style="position: relative; left: 10%;"><a  href="#empresa">Acerca de </a><br><img class="nav_logos" src="imagenes/acerca_de.png" alt="logo acerca de"></li>
            <li><a style="position: relative; left: 10%;" href="#contacto">Contacto <img style=" position:relative; margin-top:5px; width: 38%; margin-left:15%; " class="nav_logos" src="imagenes/contacto.png" alt="logo contacto"></a></li>
            <li><a href="carrito.php">Carrito</a></li> --->
            <li><a style="line-height: -1.1;" href="index.php">Cerrar sesion </a><img style="width:40px;" class="nav_logos" src="imagenes/close.png" alt="logo login"></li>
        </ul>
</nav>
<meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <style>
        table { width: 70%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        h2 { text-align: center; }
        .btn-eliminar { color: black; }
    </style>
</head>
<body>

<h2> <br> <br>Carrito de Compras</h2>
<?php if (empty($carrito)): ?>
    <p style="text-align:center;">Tu carrito está vacío.</p>
<?php else: ?>
    <table >
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio (MX)</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $totalGeneral = 0;
        foreach ($carrito as $index => $item):
            $total = $item['precio'] * $item['cantidad'];
            $totalGeneral += $total;
        ?>
            <tr>
                <td><?= htmlspecialchars($item['producto']) ?></td>
                <td>$<?= number_format($item['precio'], 2) ?></td>
                <td><?= $item['cantidad'] ?></td>
                <td>$<?= number_format($total, 2) ?></td>
                <td>
                    <form action="eliminar_carrito.php" method="post">
                        <input type="hidden" name="index" value="<?= $index ?>">
                        <button style="border-radius:10px;" type="submit" class="btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total General</strong></td>
                <td colspan="2"><strong>$<?= number_format($totalGeneral, 2) ?></strong></td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>
<!-------------------- Botones de pago 
    <div class="btnp">
        <br> <br>
        <a href="pago.php"><button class="pagos_btn">  Pago con tarjeta</button></a>
        <a href="referencia_pago.php?total=<?= $totalGeneral ?>"><button class="pagos_btn">  Crear refrencia de pago</button></a>
--------------------->
    </div>
    <?php if (!empty($carrito)): ?>
    <!-- Botones de pago (si hay productos) -->
    <div class="btnp">
        <br><br>
        <a href="pago.php">
            <button class="pagos_btn">Pago con tarjeta</button>
        </a>
        <a href="referencia_pago.php?total=<?= $totalGeneral ?>">
            <button class="pagos_btn">Crear referencia de pago</button>
        </a>
    </div>
<?php endif; ?>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #d2f1ed;
        color: #333;
        margin: 20px;
    }

    header {
        background-color:rgb(41, 213, 236);
        padding: 10px 20px;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 20px;
        border-radius: 20px;
        background-color:rgb(162, 230, 220);
    }

    .nav_logos{
          position: ralative;
          align-items: center;
          width: 30%;
        }
    .nav-links{
        font-size: 140%;
        position:relative;
        margin-left:560px;
        } 
    .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    .nav-links li a {
        text-decoration: none;
        color: #000;
        font-weight: bold;
    }

    .slogan {
        background-color: #b5e6df;
        margin-top: 20px;
        text-align: center;
        padding: 10px;
        width: 35%;
        justify-self: center;
        border-radius: 30px;
    }

    .tittle_1 {
        left: 25%;
        margin-left: 5%;
    }

    .log {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .log img {
        width: 80px;
        border-radius: 40%;
    }

    .carritoo {
        text-align: center;
    }

    .carrito table {
        text-align: center;
        margin: auto;
        width: 60%;
        background-color: #fff;
        border-collapse: collapse;
        border: 3px solid black;
    }

    .carrito table th, .carrito table td {
        padding: 10px;
        border: 3px solid #aaa;
    }

    .carrito h2 {
        text-align: center;
    }

    a {
        
        text-decoration: none;
        color: #007BFF;
    }

    a:hover {
        text-decoration: underline;
    }
    .btnp{
        position:realtive;
        text-align:center;
        
    }
    .btn_eliminar{
        border-radius:20px;
    }
    .pagos_btn {
        border: 3px solid black;
        background-color:#b5e6df;
        color:rgb(37, 43, 42);
        margin:15px;
        border-radius: 20px;
        font-size:18px;
        padding: 10px 10px;
    }

    .pagos_btn:hover {
        background-color:rgb(118, 244, 229);
    }

    
    th, td {
        border: 4px solid rgb(143, 206, 197); /* Cambia el color de las líneas */
        padding: 10px;
        text-align: center;
     }


</style>

</body>
</html>
