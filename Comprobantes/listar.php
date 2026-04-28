<?php include("../conexion.php"); ?>
<link rel="stylesheet" href="estilo.css">

<div class="container">
<h2>Lista de Comprobantes</h2>

<a href="index.php">Nuevo</a>

<table>
<tr>
<th>ID</th>
<th>Fecha</th>
<th>Número</th>
<th>Acciones</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM comprobantes");

while ($row = $res->fetch_assoc()) {
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['fecha']}</td>
<td>{$row['numero']}</td>
<td>
<a href='ver.php?id={$row['id']}'>Ver</a> |
<a href='eliminar.php?id={$row['id']}'>Eliminar</a>
</td>
</tr>";
}
?>

</table>
</div>