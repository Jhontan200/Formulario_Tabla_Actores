<?php
$conexion = new mysqli("localhost", "root", "Isaias20@04@", "primecinemas_db");
if ($conexion -> connect_error){
    die("Error de conexion: ".$conexion->connect_error);
}
?>