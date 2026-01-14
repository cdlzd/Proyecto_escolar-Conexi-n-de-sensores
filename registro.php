<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-registro">
    <h2>Registro de Usuario</h2>

    <form action="procesar_registro.php" method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>

        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="text" name="direccion" placeholder="Dirección" required>

        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <input type="hidden" name="rol" value="cliente">

        <button type="submit">Registrarme</button>

        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </form>
</div>

<style>
.form-registro{
    width: 350px;
    margin: 80px auto;
    padding: 25px;
    background: #b5e6df;
    border-radius: 12px;
    text-align: center;
}
.form-registro input{
    width: 90%;
    padding: 10px;
    margin: 8px 0;
}
.form-registro button{
    padding: 10px 25px;
    margin-top: 10px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
</style>

</body>
</html>
