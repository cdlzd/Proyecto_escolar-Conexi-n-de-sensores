<?php
// Obtener los valores desde el formulario (en este caso, los valores del POST)
$id = $_POST['id'];
$temperature = $_POST['temperature'];
$humidity = $_POST['humidity'];
$status_read_sensor_dht11 = $_POST['status_read_sensor_dht11'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Sensor</title>
    <!-- Vinculamos Bootstrap para estilos rápidos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJQ3eIS8z6x9sI5jGyf8pt9W6ir0xNJtTFLuNVq0yT9enfptG9PAyTg5dbpV" crossorigin="anonymous">
    <style>
        body {
            background-color: #00bcd4; /* Azul aqua */
            color: #fff;
        }
        .table {
            background-color: rgba(255, 255, 255, 0.8); /* Fondo blanco semitransparente */
            border-radius: 8px;
        }
        .container {
            margin-top: 50px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Datos del Sensor</h1>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Temperatura</th>
                    <th>Humedad</th>
                    <th>Estado del Sensor</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo htmlspecialchars($id); ?></td>
                    <td><?php echo htmlspecialchars($temperature); ?> °C</td>
                    <td><?php echo htmlspecialchars($humidity); ?> %</td>
                    <td><?php echo htmlspecialchars($status_read_sensor_dht11); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Vinculamos JS de Bootstrap para posibles interacciones -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0h6yJfeA7vXlX7hWk5ZT3G9OGk6q9rtH9v76V5kt0k2tmYk" crossorigin="anonymous"></script>
</body>
</html>
