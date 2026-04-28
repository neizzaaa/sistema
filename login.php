<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistema Contable</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            height: 100vh;
        }
        .card {
            border-radius: 15px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card p-4 shadow-lg" style="width: 350px;">
    <h3 class="text-center mb-3">Sistema Contable</h3>

    <form method="POST" action="validar.php">
        <input type="text" name="usuario" class="form-control mb-3" placeholder="Usuario" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

        <button class="btn btn-primary w-100">Ingresar</button>
    </form>
</div>

</body>
</html>