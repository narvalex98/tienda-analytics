<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "tienda_prueba"; 

$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Opcional pero recomendable (evita problemas con tildes)
$conexion->set_charset("utf8");
?>