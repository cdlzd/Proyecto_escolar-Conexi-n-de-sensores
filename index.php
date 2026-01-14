<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="index.css">
  <title>Iniciar Sesión</title>
<style>
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15%;
            transform: translateY(-50%);
            cursor: pointer;
            border: 1px solid gray;
            padding: 2px;
        }
        .toggle-password::before {
            content: '🔒';
        }
        .toggle-password.open::before {
            content: '🔓';
        }
    </style>
</head>
<body>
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
  

  <div class="login-container">
    <h2 class="inis">Iniciar Sesión</h2>
    <form id="login-form" action="login.php" method="POST">
      <input class="user" type="text" name="username" id="username" placeholder="Usuario" required>
      <div class="password-container">
        <input class="pass" type="password" name="password" id="password" placeholder="Contraseña" required>
        <span class="toggle-password" onclick="togglePassword()"></span>
      </div>
      <button type="submit" class="btn">Ingresar</button>
    </form>
  </div>
<!---------------- CARRUSEL 

<div class="vertical-carousel">
  <div class="carousel-images" id="carousel-images">
    <img src="imagenes/smarthome1.jpg" alt="Imagen 1">
    <img src="imagenes/smarthome2.jpg" alt="Imagen 2">
    <img src="imagenes/smarthome3.jpg" alt="Imagen 3">
  </div>
</div>
------------->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.querySelector('.toggle-password');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.add('open');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('open');
      }
    }
  </script>




<!-- Botón de accesibilidad -->
<button id="accessibilityBtn" aria-label="Opciones de accesibilidad">🧏 Accesibilidad</button>

<!-- Panel de accesibilidad -->
<div id="accessibilityPanel" aria-label="Panel de accesibilidad">
  <label>
    Modo oscuro
    <label class="switch"><input type="checkbox" id="darkModeToggle"><span class="slider"></span></label>
  </label>

  <label>
    Alto contraste
    <label class="switch"><input type="checkbox" id="contrastToggle"><span class="slider"></span></label>
  </label>

  <label>
    Navegación teclado
    <label class="switch"><input type="checkbox" id="keyboardToggle"><span class="slider"></span></label>
  </label>

  <label>
    Ajuste texto
    <label class="switch"><input type="checkbox" id="textToggle"><span class="slider"></span></label>
  </label>

  <div class="zoom-label">Zoom:
    <input type="range" id="zoomSlider" min="50" max="150" value="100"> <span id="zoomValue">100%</span>
  </div>
  <label>
  Lectura en voz alta
  <label class="switch">
    <input type="checkbox" id="readAloudToggle">
    <span class="slider"></span>
  </label>
</label>
  <button class="btnacc" onclick="simulateSubtitles()">💬 Subtítulos</button>
  <button class="btnacc" onclick="showHelp()">❓ Ayuda</button>
</div>

<!-- Subtítulo simulado -->
<div id="subtitleBox" class="subtitle-sim">Este es un ejemplo de subtítulo en tiempo real.</div>

<script>
  const panel = document.getElementById('accessibilityPanel');
  document.getElementById('accessibilityBtn').onclick = () => {
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
  };

  /// Modo oscuro
document.getElementById('darkModeToggle').onchange = function() {
    if (this.checked) {
        document.body.classList.add('dark-mode');
        document.body.classList.remove('high-contrast');
        document.getElementById('contrastToggle').checked = false;
    } else {
        document.body.classList.remove('dark-mode');
    }
};

// Alto contraste
document.getElementById('contrastToggle').onchange = function() {
    if (this.checked) {
        document.body.classList.add('high-contrast');
        document.body.classList.remove('dark-mode');
        document.getElementById('darkModeToggle').checked = false;
    } else {
        document.body.classList.remove('high-contrast');
    }
};


  // Navegación por teclado
  document.getElementById('keyboardToggle').onchange = function() {
    if (this.checked) {
      alert('Navegación por teclado activada: Usa TAB para navegar.');
    }
  };

  // Ajuste de texto
  document.getElementById('textToggle').onchange = function() {
    document.body.style.fontSize = this.checked ? '20px' : '16px';
  };

  // Zoom
  const zoomSlider = document.getElementById('zoomSlider');
  zoomSlider.oninput = function() {
    document.body.style.zoom = this.value + '%';
    document.getElementById('zoomValue').textContent = this.value + '%';
  };

  // Lectura en voz alta
  const readAloudToggle = document.getElementById('readAloudToggle');
  let speechUtterance;

  readAloudToggle.onchange = function () {
    if (this.checked) {
      speechUtterance = new SpeechSynthesisUtterance(document.body.innerText);
      window.speechSynthesis.speak(speechUtterance);
    } else {
      window.speechSynthesis.cancel();
    }
  };

  // Subtítulos simulados
  function simulateSubtitles() {
    const subtitleBox = document.getElementById('subtitleBox');
    subtitleBox.style.display = 'block';
    subtitleBox.innerText = 'Subtítulo en tiempo real simulado...';
    setTimeout(() => subtitleBox.style.display = 'none', 4000);
  }

  // Ayuda contextual
  function showHelp() {
    alert('Este panel te permite activar funciones para mejorar la accesibilidad como modo oscuro, zoom, subtítulos y más.');
  }

  // Gesto de doble toque en móvil
  let lastTouch = 0;
  document.body.addEventListener('touchstart', function(e) {
    const now = new Date().getTime();
    if (now - lastTouch < 300) {
      alert('Gesto detectado: doble toque');
    }
    lastTouch = now;
  });
</script>

</body>
</html>
