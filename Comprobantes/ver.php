<?php
include("../conexion.php");

$id = $_GET['id'];

$cab = $conn->query("SELECT * FROM comprobantes WHERE id=$id")->fetch_assoc();
$det = $conn->query("
SELECT d.*, c.nombre 
FROM detalle_comprobante d
JOIN cuentas c ON d.cuenta_id = c.id
WHERE comprobante_id=$id
");
?>

<link rel="stylesheet" href="estilo.css">

<div class="container">
<h2>Comprobante #<?php echo $cab['numero']; ?></h2>

<p><b>Fecha:</b> <?php echo $cab['fecha']; ?></p>
<p><b>Glosa:</b> <?php echo $cab['glosa']; ?></p>

<table>
<tr><th>Cuenta</th><th>Debe</th><th>Haber</th></tr>

<?php while($r = $det->fetch_assoc()) { ?>
<tr>
<td><?php echo $r['nombre']; ?></td>
<td><?php echo $r['debe']; ?></td>
<td><?php echo $r['haber']; ?></td>
</tr>
<?php } ?>

</table>
</div>