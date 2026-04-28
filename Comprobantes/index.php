<?php
include("../conexion.php");
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
}
?>

<link rel="stylesheet" href="estilo.css">

<div class="container">
<h2>Nuevo Comprobante</h2>

<form action="guardar.php" method="POST">

Fecha: <input type="date" name="fecha" required>
Número: <input type="number" name="numero" required>
Tipo Cambio: <input type="text" name="tipo_cambio">
UFV: <input type="text" name="ufv">
<br><br>
Glosa:<br>
<textarea name="glosa" style="width:100%"></textarea>

<h3>Detalle</h3>

<table id="tabla">
<tr>
<th>Cuenta</th>
<th>Debe</th>
<th>Haber</th>
<th></th>
</tr>

<tr>
<td>
<select name="cuenta_id[]">
<?php
$cuentas = $conn->query("SELECT * FROM cuentas");
while ($c = $cuentas->fetch_assoc()) {
    echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
}
?>
</select>
</td>
<td><input type="number" step="0.01" name="debe[]"></td>
<td><input type="number" step="0.01" name="haber[]"></td>
<td><button type="button" onclick="eliminarFila(this)">X</button></td>
</tr>

</table>

<button type="button" onclick="agregarFila()">+ Agregar</button>

<br><br>

<button type="submit">Guardar</button>

</form>
</div>

<script>
function agregarFila() {
    let tabla = document.getElementById("tabla");
    let fila = tabla.rows[1].cloneNode(true);
    tabla.appendChild(fila);
}

function eliminarFila(btn) {
    let fila = btn.parentNode.parentNode;
    fila.remove();
}
</script>