<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú</title>
    <link rel="stylesheet" href="menu.css">
</head>
<body>

<!-- Barra de Navegación -->
<nav>
    <div class="logo">
      <div class="log">   
        <img src="imagenes/logotipo.jpg" alt="logo">
        <h1 class="tittle_1">InnovAge Technology 01</h1>
      </div>
    </div> 
    <section class="slogan">
        <h1>"Monitoreo integral para una vida plena"</h1>
    </section>
  </nav>
  

<!-- Botones de menú -->
<div class="menu-container">
    <button class="btn" onclick="showAuth('Temperatura', 'home.php')">
        Temperatura
        <img src="imagenes/temp01.png" alt="Icono temperatura">
        <div class="tooltip"> ? <span class="tooltiptext">El sensor de temperatura logra caotar la temoeratura ambiente y avisa si es que el clima es demasiado calido para la persona y si requiere encender algun ventilador o clima.</span>
        </div>
    </button>
    <button class="btn" onclick="showAuth('Hidratación', 'hidratacion.php')">
        Hidratación
        <img style=" border-radius:90px;" src="imagenes/hdr01.jpg" alt="Icono hidratación">
        <div class="tooltip"> ? <span class="tooltiptext">El sensor de hidratacion nos permite identificar si nuestro adulto mayor esta hidratado o no.</span>
        </div>
    </button>
    <button class="btn" onclick="showAuth('Presión', 'presion.php')">
        Frecuencia cardiaca
        <img style=" border-radius:90px;"src="imagenes/pr01.jpg" alt="Icono presión">
        <div class="tooltip"> ? <span class="tooltiptext">El sensor cardiaco mide los latidos de nuestro adulto mayor y nos alerta en caso de que haya valores altos</span>
        </div>
    </button>
    <button class="btn" onclick="showAuth('Caídas', 'caidas.php')">
        Caídas
        <img src="imagenes/cd01.png" alt="Icono caídas">
        <div class="tooltip"> ? <span class="tooltiptext">El sensor de caidas mide la aceleracion de lo mivimiento s de un adulto mayor y nos avisa si hay una aceleracion anormal. </span>
        </div>
    </button>

    <!-- Contenedor de Captcha -->
    <div id="auth-modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span> <!-- Botón de cerrar -->
            <h3>Autenticación Requerida</h3>
            <p>Ingresa el siguiente código para acceder a <span id="selected-option"></span>:</p>
            <div class="captcha" id="captcha-code"></div>
            <input type="text" id="captcha-input" placeholder="Escribe el código aquí">
            <button class="btn" onclick="validateCaptcha()">Validar</button>
        </div>
    </div>



<!-- Script -->
<script>
    let currentCaptcha = "";
    let selectedPage = "";

function generateCaptcha() {
    let chars = 'AbCDeFGHiJKlMNoPQRsTUVwXYz0123456789$#*/';
    let captcha = '';
    for (let i = 0; i < 6; i++) {
        captcha += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return captcha;
}

function showAuth(option, page) {
    document.getElementById("selected-option").innerText = option;
    selectedPage = page;
    let captcha = generateCaptcha();
    document.getElementById("captcha-code").innerText = captcha;
    document.getElementById("captcha-input").value = ""; // Limpiar input cada vez
    document.getElementById("auth-modal").style.display = "block"; // Mostrar modal
}

function validateCaptcha() {
    let userInput = document.getElementById("captcha-input").value;
    let captchaCode = document.getElementById("captcha-code").innerText;
    if (userInput === captchaCode) {
        window.location.href = selectedPage;
    } else {
        alert("Código incorrecto. Inténtalo de nuevo.");
    }
}

function closeModal() {
    document.getElementById("auth-modal").style.display = "none"; // Cerrar modal
}

window.onclick = function(event) {
    const modal = document.getElementById('auth-modal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

    // Reiniciar Captcha al recargar
    window.onload = () => {
        document.getElementById('auth-container').style.display = 'none';
    };
</script>

</body>
</html>

