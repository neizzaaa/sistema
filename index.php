<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("conexion.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema Contable</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar {
            background-color: #1e3c72;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand">Sistema Contable</span>

    <div class="text-white">
        <?php echo $_SESSION['usuario']; ?>
        <a href="logout.php" class="btn btn-danger btn-sm ms-3">Salir</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- FORMULARIO -->
    <div class="card p-4 shadow mb-4">
        <h4>Registrar Cuenta</h4>

        <form method="POST" action="guardar.php">
            <div class="row g-3">

                <div class="col-md-2">
                    <input type="text" name="codigo" class="form-control" placeholder="Código" required>
                </div>

                <div class="col-md-3">
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="nivel" class="form-control" placeholder="Nivel" min="1" max="4" required>
                </div>

                <div class="col-md-2">
                    <select name="tipo" class="form-control">
                        <option>Activo</option>
                        <option>Pasivo</option>
                        <option>Patrimonio</option>
                        <option>Ingresos</option>
                        <option>Gastos</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="padre_id" class="form-control">
                        <option value="">Padre</option>
                        <?php
                        $res = $conexion->query("SELECT * FROM cuentas");
                        while($r = $res->fetch_assoc()){
                            echo "<option value='{$r['id']}'>{$r['codigo']} - {$r['nombre']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-1">
                    <button class="btn btn-success w-100">+</button>
                </div>

            </div>
        </form>
    </div>

    <!-- TABLA -->
    <div class="card p-4 shadow">
        <h4>Listado de Cuentas</h4>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Nivel</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

            <?php
            function mostrar($conexion, $padre = NULL, $nivel = 0){
                $query = is_null($padre)
                    ? "SELECT * FROM cuentas WHERE padre_id IS NULL"
                    : "SELECT * FROM cuentas WHERE padre_id = $padre";

                $res = $conexion->query($query);

                while($fila = $res->fetch_assoc()){
                    echo "<tr>
                        <td>{$fila['codigo']}</td>
                        <td>".str_repeat('— ', $nivel) . $fila['nombre']."</td>
                        <td>{$fila['nivel']}</td>
                        <td>{$fila['tipo']}</td>
                        <td>
                            <a href='editar.php?id={$fila['id']}' class='btn btn-warning btn-sm'>Editar</a>
                            <a href='eliminar.php?id={$fila['id']}' class='btn btn-danger btn-sm'>Eliminar</a>
                        </td>
                    </tr>";

                    mostrar($conexion, $fila['id'], $nivel + 1);
                }
            }

            mostrar($conexion);
            ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>