<?php
include("conexion.php");

$id = $_POST['id'];
$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$nivel = $_POST['nivel'];

$sql = "UPDATE cuentas 
        SET codigo='$codigo', nombre='$nombre', nivel='$nivel'
        WHERE id=$id";

$conexion->query($sql);

header("Location: index.php");
?>