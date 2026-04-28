<?php
include("../conexion.php");

$id = $_GET['id'];

$conn->query("DELETE FROM detalle_comprobante WHERE comprobante_id=$id");
$conn->query("DELETE FROM comprobantes WHERE id=$id");

header("Location: listar.php");
?>