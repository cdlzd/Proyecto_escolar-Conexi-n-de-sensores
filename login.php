<?php
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "sistema_login");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Buscar usuario por correo o username
    $sql = "SELECT id, username, password, rol FROM usuarios WHERE username = ? OR username = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        
        // Si las contraseñas están cifradas, usa password_verify()
        // if (password_verify($password, $usuario['password'])) {
            if ($password === $usuario['password']) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['username'];
                $_SESSION['usuario_rol'] = $usuario['rol'];
            
                if ($usuario['rol'] === 'admin') {
                    header('Location: admin_dashboard.php');
                } else {
                    header('Location: comprar.php');
                }
                exit;
            } else {
                $error = 'Contraseña incorrecta';
            }
                   
    } else {
        $error = 'Usuario no encontrado';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<?php if ($error): ?>
    <p style="color:red"><?= $error ?></p>
<?php endif; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
<div class="login-container">
    <h2 class="inis">Iniciar Sesión</h2>
<form id="login-form" action="login.php" method="POST">
<input class="user" type="text" name="username" id="username" placeholder="Correo o usuario" required>
  <div class="password-container">
    <input class="pass" type="password" name="password" id="password" placeholder="Contraseña" required>
    <span class="toggle-password" onclick="togglePassword()"></span>
  </div>
  <button type="submit" class="btn" name="login">Ingresar</button>
</form>
</div>
    

    <style>
            body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #d2f1ed;
            color: #333;
            margin: 20px;
        }

        header {
            background-color: #b5e6df;
            padding: 10px 20px;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            justify-content: space-between;
            align-items: center;
            }
            .log img{
                width: 80px;
                border-radius:40%;
            }
            .nav-links{
                font-size: 180%;
            }

        .carritoo{
          text-align:center;
        }
        .carrito table{
          text-align:center;
        }

        .login-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            
            background: rgba(10, 143, 155, 0.8);
            padding: 25px;
            border-radius: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            
            width: 300px; /* o el tamaño que necesites */
            max-width: 90%;
        }
        
        .login-container h2 {
            color: #f8fbfc; /* PMS 312 */
            
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px -10px;
            border: none;
            border-radius: 5px;
        }
        .btn {
            position: relative;
            background-color: rgba(10, 143, 155, 0.8);
            color: white;
            font-size: 100%;
            width: 45%;
            bottom: -7px;
            padding: 10px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            border: 4px solid rgba(29, 30, 31, 0.69) ;
        }
        .btn:hover {
            background-color: rgba(10, 143, 155, 0.8); /* PMS 319 */
        }

        img {
            width: 25%;
            border-radius: 20%;
            display: flex;
            margin: 5%;
            justify-self: center;

        }
        .inis {
            
            position: relative;
            font-size: 286%;
            width: 120%;
            right: 10%;
            justify-content: center;
            text-align: center;
            border-radius: 30px;
        }
        .user{
            border-radius: 10px;
            font-size: 130%;
            width: 70%;
            border: 5px solid rgba(46, 68, 75, 0.69) ;
        }

        .pass{
            border-radius: 10px;
            font-size: 130%;
            width: 70%;
            border: 5px solid rgba(61, 83, 91, 0.69) ;
        }
/* Estilos básicos ya definidos arriba... */


nav {
    flex-wrap: wrap;
    padding: 10px;
}
.logo, .log {
    display: flex;
    align-items: center;
    gap: 10px;
}
.logo img {
    width: 50px;
    height: auto;
}
.tittle_1 {
    font-size: 1.2rem;
}
.nav-links {
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
}



/* Título adaptativo */
.inis {
    font-size: 2rem;
    width: 100%;
    right: 0;
}

/* Responsivo para input y botón */
input, .btn {
    font-size: 1rem;
    width: 70%;
    margin: 10px auto;
}

/* Imagen responsiva */
img {
    width: 100%;
    max-width: 100px;
    height: auto;
}

/* Media Queries */
@media (max-width: 768px) {
    .nav-links {
        flex-direction: column;
        align-items: center;
    }

    .inis {
        font-size: 1.8rem;
    }

    .btn {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .tittle_1 {
        font-size: 1rem;
    }

    .inis {
        font-size: 1.5rem;
    }

    .user, .pass {
        width: 80%;
    }
}
    </style>

</body>
</html>
