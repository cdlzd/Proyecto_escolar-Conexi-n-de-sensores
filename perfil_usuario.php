<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// ✅ Obtener datos del usuario
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

// ✅ Obtener facturas del usuario
$sql_fact = "SELECT * FROM facturas WHERE usuario_id = ? ORDER BY fecha_emision DESC";
$stmt_fact = $conn->prepare($sql_fact);
$stmt_fact->bind_param("i", $usuario_id);
$stmt_fact->execute();
$facturas = $stmt_fact->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Perfil</title>
<style>
body{
    background:#f2f2f2;
    font-family: Arial;
    padding: 40px;
}
.contenedor{
    max-width: 1000px;
    margin:auto;
}
.caja{
    background:white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
}
h2{color:#0a8c7d;}
input{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    background:#0a8c7d;
    color:white;
    border:none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor:pointer;
}
table{
    width:100%;
    border-collapse: collapse;
}
th,td{
    border:1px solid #ccc;
    padding:10px;
}
th{
    background:#27efd1;
}
.boton{
    text-decoration:none;
    padding:6px 12px;
    border-radius:6px;
    color:white;
}
.ver{background:#3498db;}
.pdf{background:#2ecc71;}
</style>
</head>
<body>

<div class="contenedor">

<!-- ✅ DATOS DEL USUARIO -->
<div class="caja">
<h2>Mi Perfil</h2>

<form method="POST" action="actualizar_perfil.php">
<input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>
<input type="text" name="apellido" value="<?= $usuario['apellido'] ?>" required>
<input type="email" name="email" value="<?= $usuario['email'] ?>" required>
<input type="text" name="telefono" value="<?= $usuario['telefono'] ?>">
<input type="text" name="direccion" value="<?= $usuario['direccion'] ?>">

<button type="submit">Actualizar datos</button>
</form>
</div>

<!-- ✅ CAMBIO DE CONTRASEÑA -->
<div class="caja">
<h2>Cambiar contraseña</h2>
<form method="POST" action="cambiar_password.php">
<input type="password" name="password" placeholder="Nueva contraseña" required>
<button type="submit">Cambiar contraseña</button>
</form>
</div>

<!-- ✅ HISTORIAL DE FACTURAS -->
<div class="caja">
<h2>Mis Facturas</h2>

<table>
<tr>
    <th>#</th>
    <th>Fecha</th>
    <th>Total</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($f = $facturas->fetch_assoc()): ?>
<tr>
    <td><?= $f['id'] ?></td>
    <td><?= $f['fecha_emision'] ?></td>
    <td>$<?= number_format($f['total'],2) ?></td>
    <td><?= $f['estado'] ?></td>
    <td>
        <a class="boton ver" href="ver_factura.php?id=<?= $f['id'] ?>">Ver</a>
        <a class="boton pdf" href="descargar_factura.php?id=<?= $f['id'] ?>">PDF</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<a href="comprar.php">Volver a la tienda</a>

</div>

</body>
</html>
