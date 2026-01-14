<?php
session_start();

// Validar carrito
if (!isset($_SESSION['carrito']) || count($_SESSION['carrito']) === 0) {
    echo "<p>No hay productos en el carrito para facturar.</p>";
    echo '<a href="carrito.php">Volver al carrito</a>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Generar factura</title>

  <style>
    body{
        margin:0;
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(120deg, #30cfd0, #330867);
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .contenedor-factura{
        width:900px;
        background:#fff;
        border-radius:15px;
        overflow:hidden;
        display:flex;
        box-shadow:0 10px 30px rgba(0,0,0,.3);
    }

    /* LADO IZQUIERDO */
    .lado-izquierdo{
        width:40%;
        background: linear-gradient(135deg, #27efd1, #2f80ed);
        color:white;
        display:flex;
        flex-direction:column;
        justify-content:center;
        align-items:center;
        padding:40px;
    }

    .lado-izquierdo h2{
        font-size:26px;
        margin-bottom:10px;
        text-align:center;
    }

    .lado-izquierdo p{
        text-align:center;
        font-size:14px;
        opacity:.9;
    }

    /* LADO DERECHO */
    .lado-derecho{
        width:60%;
        padding:40px;
        background:#1f2937;
        color:white;
        overflow-y:auto;
        max-height:90vh;
    }

    .lado-derecho h2{
        text-align:center;
        margin-bottom:20px;
    }

    .lado-derecho h3{
        margin-top:25px;
        font-size:16px;
        color:#38f2c0;
    }

    label{
        display:block;
        margin-top:12px;
        font-size:13px;
    }

    input, select{
        width:100%;
        padding:10px;
        margin-top:5px;
        border:none;
        border-radius:6px;
        outline:none;
        font-size:14px;
    }

    input:focus, select:focus{
        box-shadow:0 0 0 2px #38f2c0;
    }

    .btn-factura{
        width:100%;
        margin-top:25px;
        padding:12px;
        background:#38f2c0;
        border:none;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
        transition:.3s;
    }

    .btn-factura:hover{
        background:#2bd4a9;
    }

  </style>
</head>
<body>

<div class="contenedor-factura">

    <!-- LADO IZQUIERDO -->
    <div class="lado-izquierdo">
        <div>
          <img style="width: 100px; height: 100px; object-fit: cover;
          clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%); 
          box-shadow: 0 0 20px 25px #42f1ceff; filter: drop-shadow(0 0 15px #ff00ff)"
           src="imagenes/logotipo.jpg" alt="logo">
        </div>
        <h2>InnovAge Technology 001</h2>
        <p>Generación de factura electrónica segura y rápida.</p>
    </div>

    <!-- LADO DERECHO -->
    <div class="lado-derecho">
        <h2>Generar Factura</h2>

        <form action="generar_factura.php" method="POST">

            <h3>Datos del Emisor</h3>
            <label>Nombre o razón social</label>
            <input type="text" name="emisor_nombre" required>

            <label>RFC</label>
            <input type="text" name="emisor_rfc" required>

            <label>Régimen Fiscal</label>
            <select name="emisor_regimen" required>
                <option value="601">601- General de Ley Personas Morales</option> 
                <option value="603">603- Personas Morales con Fines no Lucrativos</option> 
                <option value="605">605- Sueldos y Salarios e Ingresos Asimilados a Salarios</option> 
                <option value="606">606- Arrendamiento</option> 
                <option value="607">607- Régimen de Enajenación o Adquisición de Bienes</option> 
                <option value="608">608- Demás ingresos</option> 
                <option value="609">609- Consolidación</option> 
                <option value="611">611- Ingresos por Dividendos (socios y accionistas)</option> 
                <option value="612">612- Personas Físicas con Actividades Empresariales y Profesionales</option> 
                <option value="614">614- Ingresos por intereses</option> 
                <option value="615">615- Régimen de los ingresos por obtención de premios</option> 
                <option value="616">616- Sin obligaciones fiscales</option> 
                <option value="620">620- Sociedades Cooperativas de Producción que optan por Diferir sus Ingresos</option> 
                <option value="621">621- Incorporación Fiscal</option> 
                <option value="622">622- Actividades Agrícolas, Ganaderas, Silvícolas y Pesqueras</option> 
                <option value="623">623- Opcional para Grupos de Sociedades</option> 
                <option value="624">624- Coordinados</option> 
                <option value="626">626- RESICO (Régimen Simplificado de Confianza)</option> 
                <option value="626">626- Régimen Simplificado de Confianza (RESICO)</option> 
                <option value="628">628- Hidrocarburos</option> 
                <option value="629">629- De los Regímenes Fiscales Preferentes y de las Empresas Multinacionales</option> 
                <option value="630">630- Enajenación de acciones en bolsa de valores</option>
            </select>

            <label>Lugar de expedición (C.P.)</label>
            <input type="text" name="lugar_expedicion" required>


            <h3>Datos del Receptor</h3>
            <label>Nombre o razón social</label>
            <input type="text" name="receptor_nombre" required>

            <label>RFC</label>
            <input type="text" name="receptor_rfc" required>

            <label>Uso del CFDI</label>
            <select name="cfdi_uso" required>
                <option value="G01">G01- Adquisición de mercancías</option> 
                <option value="G02">G02- Devoluciones, descuentos o bonificaciones</option> 
                <option value="G03">G03- Gastos en general</option> 
                <option value="I01">I01- Construcciones</option> 
                <option value="I02">I02- Mobilario y equipo de oficina por inversiones</option> 
                <option value="I03">I03- Equipo de transporte</option> 
                <option value="I04">I04- Equipo de computo y accesorios</option> 
                <option value="I05">I05- Dados, troqueles, moldes, matrices y herramental</option> 
                <option value="I06">I06- Comunicaciones telefónicas</option> 
                <option value="I07">I07- Comunicaciones satelitales</option> 
                <option value="I08">I08- Otra maquinaria y equipo</option> 
                <option value="D01">D01- Honorarios médicos, dentales y gastos hospitalarios.</option> 
                <option value="D02">D02- Gastos médicos por incapacidad o discapacidad</option> 
                <option value="D03">D03- Gastos funerales.</option> 
                <option value="D04">D04- Donativos.</option> 
                <option value="D05">D05- Intereses reales efectivamente pagados por créditos hipotecarios (casa habitación).</option> 
                <option value="D06">D06- Aportaciones voluntarias al SAR.</option> 
                <option value="D07">D07- Primas por seguros de gastos médicos.</option> 
                <option value="D08">D08- Gastos de transportación escolar obligatoria.</option> 
                <option value="D09">D09- Depósitos en cuentas para el ahorro, primas que tengan como base planes de pensiones.</option> 
                <option value="D10">D10- Pagos por servicios educativos (colegiaturas)</option> 
                <option value="P01">P01 - Por definir</option>
            </select>

            <h3>Forma y Método de Pago</h3>
            <label>Forma de pago</label>
            <select name="forma_pago" required>
                <option value="01">Efectivo</option>
                <option value="03">Transferencia</option>
                <option value="04">Tarjeta</option>
            </select>

            <label>Método de pago</label>
            <select name="metodo_pago" required>
                <option value="PUE">Pago en una sola exhibición</option>
                <option value="PPD">Pago en parcialidades</option>
            </select>

            <button type="submit" class="btn-factura">Generar Factura</button>
            <br>
        </form>
    <a href="pago.php"><button type="text" class="btn-factura">Regresar a datos de pago</button></a>
    </div>

</div>

</body>
</html>
