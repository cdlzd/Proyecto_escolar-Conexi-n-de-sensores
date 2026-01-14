<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Monitor de Caídas - Gauge</title>
    <link rel="stylesheet" href="caidas_style.css">
    <script src="https://cdn.jsdelivr.net/npm/raphael@2.3.0/raphael.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/justgage@1.3.5/justgage.min.js"></script>
    <link rel="stylesheet" href="caidas.css">
    <nav>
  <!-- Botón de inicio -->
  <a href="menu.php" class="inicio-btn">
    <img src="imagenes/INICIO.jpeg" alt="icono de inicio">
  </a>

  <!-- Logo y título -->
  <div class="logo-container">
    <img src="imagenes/logotipo.jpg" alt="logo">
    <h1 class="tittle_1">InnovAge Technology 01</h1>
  </div>

  <!-- Menú de navegación -->
  <ul class="nav-links">
    <li><a href="home.php">Temperatura</a></li>
    <li><a href="pulso.php">Frecuencia cardiaca</a></li>
    <li><a href="hidratacion.php">Hidratación</a></li>
    <li><a href="#">Cerrar sesión</a></li>
  </ul>
</nav>

</head>
    

<body>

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
        .rojo { color: red; font-weight: bold; }
        .amarillo { color: orange; font-weight: bold; }
        .verde { color: green; font-weight: bold; }

        .logo{
                    display: flex;
                }
                .logo img{
                    display: flex;
                    width: 80px;
                    border-radius:40%;
                }
            
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: auto;
            background-color: #b5e6df;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
            font-size: 140%;
        }

        .nav-links li a {
            text-decoration: none;
            color: #000;
            font-weight: bold;
        }

        .container {
            max-width: 400px;
            margin: auto;
        }
        #gauge {
            width: 100%;
            height: 300px;
        }
        #alerta {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
            padding: 10px;
            border-radius: 8px;
        }
        .verde { background-color: lightgreen; color: green; }
        .amarillo { background-color: yellow; color: darkorange; }
        .rojo { background-color: red; color: white; }
        #error-msg {
            color: red;
            margin-top: 10px;
        }
    </style>
    <div class="container" style="display: flex; gap: 30px; align-items: flex-start; position:relative; margin-left: 320px;">
        
     <!-- ⚙️ Gauge y estado -->
        <div style="flex: 1; margin: 20px;">
            <h2>Monitor de Aceleración (Caídas)</h2>
            <div id="gauge" style="width:300px; height:160px; "></div>
            <p id="alerta" class="verde">Esperando datos...</p>
            <p id="error-msg"></p>
    </div>
        <!-- 📊 Tabla para registrar datos -->
         <div style="flex: 1;">
            <h3>Historial de Lecturas</h3>
            <table id="tabla-datos" border="1" style=" margin: 20px;width:180%; text-align:center; border-collapse: collapse;">
                <thead>
                    <tr style="background-color:#b5e6df;">
                        <th>Hora</th>
                        <th>Aceleración (g)</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
    </div>
    </div>
<script>
    const g = new JustGage({
        id: "gauge",
        value: 0,
        min: 0,
        max: 50,
        title: "Aceleración (g)",
        label: "g"
    });

    function actualizarGauge() {
        fetch("https://blynk.cloud/external/api/get?token=zarzPy0LOoJFN-ZanhtAxdxXuwSqWF61&v3")
            .then(response => {
                if (!response.ok) throw new Error("Error en la respuesta del servidor");
                return response.text();
            })
            .then(data => {
                const aceleracion = parseFloat(data);
                const alerta = document.getElementById("alerta");
                const error = document.getElementById("error-msg");

                if (isNaN(aceleracion)) {
                    alerta.textContent = "⚠ Valor no válido recibido";
                    alerta.className = "amarillo";
                    error.textContent = "El valor recibido no es un número: " + data;
                    return;
                }

                g.refresh(aceleracion);
                error.textContent = "";

                let estado = "";
                if (aceleracion >= 30) {
                    estado = "🚨 ¡Posible caída!";
                    alerta.textContent = estado;
                    alerta.className = "rojo";
                } else if (aceleracion >= 20) {
                    estado = "⚠ Movimiento fuerte";
                    alerta.textContent = estado;
                    alerta.className = "amarillo";
                } else {
                    estado = "🟢 Estado normal";
                    alerta.textContent = estado;
                    alerta.className = "verde";
                }

                // Agregar fila a la tabla
                const tabla = document.querySelector("#tabla-datos tbody");
                const fila = document.createElement("tr");
                const hora = new Date().toLocaleTimeString();

                fila.innerHTML = `
                    <td>${hora}</td>
                    <td>${aceleracion.toFixed(2)}</td>
                    <td>${estado}</td>
                `;
                tabla.prepend(fila); // Añade la fila al principio
                // 🧹 Limpiar si hay más de 15 filas
                if (tabla.rows.length > 15) {
                   tabla.innerHTML = "";
            }
            })

            .catch(err => {
                document.getElementById("error-msg").textContent = "❌ Error: " + err.message;
            });
    }
    setInterval(actualizarGauge, 2000);
    actualizarGauge();
    
</script>