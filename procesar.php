<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$nacionalidad = $_POST['nacionalidad'];

$consulta = "insert into actores(nombre_completo, nacionalidad)
values('$nombre','$nacionalidad')";

if ($conexion->query($consulta) === TRUE) {
    header("Location: listar.php");
    echo "Registro exitoso";
} else {
    echo "Error: " . $conexion->error;
}
?>