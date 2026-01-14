<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>InnovAge Technology 001</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stock-info {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }
        .stock-bajo {
            color: #e74c3c;
            font-weight: bold;
        }
        .stock-disponible {
            color: #27ae60;
        }
        .agotado {
            opacity: 0.6;
        }
        .agotado button {
            background-color: #95a5a6 !important;
            cursor: not-allowed;
        }
        .alertas {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .alertas .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alertas .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
<header>
    <nav>
    <?php
    session_start();
    require 'conexion.php';
    
    $cantidad_total = 0;
    if (!empty($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $item) {
            $cantidad_total += $item['cantidad'] ?? 1;
        }
    }
    
    // Mostrar alertas
    if (isset($_SESSION['error'])) {
        echo '<div class="alertas"><div class="error">' . $_SESSION['error'] . '</div></div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo '<div class="alertas"><div class="success">' . $_SESSION['success'] . '</div></div>';
        unset($_SESSION['success']);
    }
    ?>

        <div style="display:inline-block" class="logo">
        <div class="log">  
        <img src="imagenes/logotipo.jpg" alt="logo">
        <h1 class="tittle_1">InnovAge Technology 01</h1></div>
        </div> 
        <ul class="nav-links">
            <div class="carrito-container">
    
</div>
<li><a href="perfil.php">Ver perfil</a> </li>            
<li style="margin-left: 35%;">
    <a href="carrito.php" class="carrito-icono" style="position: relative; font-size: 24px;">Carrito
        🛒
        <?php if ($cantidad_total > 0): ?>
            <span class="carrito-contador" style="
                position: absolute;
                top: -10px;
                right: -15px;
                background-color: red;
                color: white;
                border-radius: 50%;
                padding: 3px 7px;
                font-size: 12px;
                font-weight: bold;
            "><?= $cantidad_total ?></span>
        <?php endif; ?>
    </a>
</li>
            <li><a style="line-height: 1.1; margin-left: -10%;" href="logout.php">Cerrar sesion 
                <br></a><img class="nav_logos" style=" position:relative; margin-top:5px; width: 25%; " src="imagenes/login.png" alt="logo login"></li>
        </ul>
    </nav>
    
</header>

<main>
    <section class="slogan">
        <h1>"Monitoreo integral para una vida plena"</h1>
    </section>

   <section id="servicios">
    <h2 style="position:relative; text-align:center;">Nuestros servicios</h2>
    <div class="servicios-contenedor">

        <?php
        // Obtener productos de la base de datos
        $sql = "SELECT id, nombre, descripcion, precio, stock, imagen FROM productos WHERE activo = 1 ORDER BY id";
        $result = $conn->query($sql);
        
        while($producto = $result->fetch_assoc()):
            $agotado = $producto['stock'] <= 0;
            $stock_bajo = $producto['stock'] > 0 && $producto['stock'] <= 3;
        ?>
        
        <div class="servicio <?= $agotado ? 'agotado' : '' ?>">
            <form class="agregar-form" action="agregar_carrito.php" method="post">
                <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
                <input type="hidden" name="id" value="<?= $producto['id'] ?>">
                <input type="hidden" name="producto" value="<?= $producto['nombre'] ?>">
                <input type="hidden" name="precio" value="<?= $producto['precio'] ?>">
                <input type="hidden" name="cantidad" value="1">
                
                <div class="stock-info <?= $stock_bajo ? 'stock-bajo' : 'stock-disponible' ?>">
                    <?php if ($agotado): ?>
                        ❌ AGOTADO
                    <?php elseif ($stock_bajo): ?>
                        ⚠️ Últimas <?= $producto['stock'] ?> unidades
                    <?php else: ?>
                        ✅ En stock: <?= $producto['stock'] ?> unidades
                    <?php endif; ?>
                </div>
                
                <button type="submit" <?= $agotado ? 'disabled' : '' ?>>
                    <?= $agotado ? 'Producto Agotado' : 'Agregar al carrito' ?>
                </button>
            </form>
            <h3><?= $producto['nombre'] ?></h3>
            <p class="txt">$<?= number_format($producto['precio'], 2) ?> MX - <?= $producto['descripcion'] ?></p>
        </div>

        <?php endwhile; ?>

    </div>
</section>

</main>

<!-- Mantener el mismo CSS que tenías -->
<style>
    nav{
        background-color:rgb(159, 230, 219);
    }
        .nav_logos{
          position: ralative;
          align-items: center;
          width: 15%;
        }
        .nav-links{
            position:inline-block;
            font-size: 90%;
            position:relative;
            margin-left:900px;
        }  

            .slogan{
                background-color: #b5e6df;
                margin-top:20px;
                text-align: center;
                padding:10px;
                width: 35%;
                justify-self: center;
                border-radius:30px
            }

            .tittle_1{
                left:25%;
                margin-left:5%;
            }

            .log{
                display: flex;
            }
            .log img{
                display: flex;
                width: 80px;
                height:90px;
                border-radius:40%;
            }
            .nav-links{
                font-size: 180%;
            }
            .txt{
                font-size: 120%;
            }
            #empresa{
            background-color: #cceae6;
            }
            .text{
                position: relative;                
                margin-left: 5%;
                margin-right: 5%;
                line-height: 1.5;
            }
            .redes contenedor {
                display: inline-block;
                width: 90%;
            }

    .carrito-container {
        position: relative;
        display: inline-block;
    }

    .carrito-icono {
        position: relative;
        font-size: 24px;
        color: #006666;
        text-decoration: none;
    }

    .carrito-contador {
        position: absolute;
        top: -10px;
        right: -15px;
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 3px 7px;
        font-size: 12px;
        font-weight: bold;
    }

</style>

    <seccion class="cont" >
    <footer>
        <p>InnovAge Technology 01</p>
        <p>Ubicación: Calle de ejemplo 123, Nueva York, NY 43415</p>
        <p>Contacto: innovAgetechnology001@gmail.com - +52 443-869-9065</p>
        <a href="Aspectos_legales.php">Aviso de privacidad y seguridad</a>
    </footer>
    </seccion>
</body>
</html>