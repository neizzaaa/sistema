<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("conexion.php");

$usuario = $_POST['usuario'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM usuarios 
        WHERE usuario='$usuario' AND password='$password'";

$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
    header("Location: index.php");
} else {
    echo "<div style='color:red;text-align:center;margin-top:20px;'>
            ❌ Usuario o contraseña incorrectos
          </div>";
}
?>