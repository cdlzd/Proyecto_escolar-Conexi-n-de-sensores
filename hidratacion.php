<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="hidratacion.css">
    <title>Monitor de Hidratación</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <nav>
    <a href="menu.php"> 
      <button>
        <img style="display:flex; position:absolute; width:60px; left:20px; top:20px; border-radius: 100%" src="imagenes/INICIO.jpeg" alt="icono de inicio">
        </button>
        </a> 
        <div style="display:inline-block" class="logo">
        <div class="logo">   
        <img src="imagenes/logotipo.jpg" alt="logo">
        <h1 class="tittle_1">InnovAge Technology 01</h1></div>
        </div> 
        <ul class="nav-links">
            <li><a href="#servicios">Temperatura</a></li>
            <li><a href="#empresa">Frecuencia cardiaca</a></li>
            <li><a href="#contacto">Caidas</a></li>
            <li><a href="#">Cerrar sesion</a></li>
        </ul>
    </nav>

</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Monitor de Hidratación</h2>
        <p class="text-center">Visualización en tiempo real del nivel de hidratación</p>
        
        <div class="card p-3">
            <h4>Nivel de Hidratación Actual</h4>
            <div class="progress" style="height: 30px;">
                <div id="nivelHidratacion" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
            </div>
            <div id="alertaHidratacion" class="alert mt-3 d-none" role="alert"></div>
        </div>
        
        <div class="mt-4">
            <h5>Última medición: <span id="ultimaMedicion">Cargando...</span></h5>
            <h5>Historial de registros</h5>
            <ul id="historial" class="list-group"></ul>
        </div>
    </div>
    <style>
        body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #d2f1ed;
    color: #333;
}

head {
    background-color:rgb(160, 230, 219);
    padding: 10px 20px;
}
.logo{
            display: flex;
        }
        .logo img{
            display: flex;
            width: 80px;
            border-radius:40%;
        }
        </style>
    <script>
        function actualizarDatos() {
            fetch('obtener_hidratacion.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('ultimaMedicion').textContent = data.ultimo_nivel + '%';
                    let barra = document.getElementById('nivelHidratacion');
                    barra.style.width = data.ultimo_nivel + '%';
                    barra.textContent = data.ultimo_nivel + '%';
                    
                    let alerta = document.getElementById('alertaHidratacion');
                    if (data.ultimo_nivel < 30) {
                        alerta.textContent = '¡Alerta! Nivel de hidratación bajo. Es necesario tomar líquidos.';
                        alerta.className = 'alert alert-danger mt-3';
                    } else if (data.ultimo_nivel < 50) {
                        alerta.textContent = 'Advertencia: Niveles de hidratación moderadamente bajos.';
                        alerta.className = 'alert alert-warning mt-3';
                    } else {
                        alerta.className = 'alert mt-3 d-none';
                    }
                    
                    let historial = document.getElementById('historial');
                    historial.innerHTML = '';
                    data.historial.forEach(registro => {
                        let li = document.createElement('li');
                        li.className = 'list-group-item';
                        li.textContent = `Nivel: ${registro.nivel}% - ${registro.fecha}`;
                        historial.appendChild(li);
                    });
                });
        }
        setInterval(actualizarDatos, 5000);
    </script>
</body>
</html>
