<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("conexion.php");


$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$nivel = $_POST['nivel'];
$tipo = $_POST['tipo'];

if(strlen($codigo) < 6){
    echo "El código debe tener al menos 6 dígitos";
    exit();
}

$sql = "INSERT INTO cuentas (codigo, nombre, nivel, tipo)
        VALUES ('$codigo', '$nombre', '$nivel', '$tipo')";

if ($conexion->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>