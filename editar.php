<?php
include("conexion.php");

$id = $_GET['id'];
$resultado = $conexion->query("SELECT * FROM cuentas WHERE id=$id");
$fila = $resultado->fetch_assoc();
?>

<form method="POST" action="actualizar.php">
    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

    Código: <input type="text" name="codigo" value="<?php echo $fila['codigo']; ?>"><br><br>
    Nombre: <input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>"><br><br>
    Nivel: <input type="number" name="nivel" value="<?php echo $fila['nivel']; ?>"><br><br>

    <input type="submit" value="Actualizar">
</form>