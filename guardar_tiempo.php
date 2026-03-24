<?php
include("config/conexion.php");
session_start();
include("config/logs.php");

if(isset($_SESSION['visita_id']) && isset($_SESSION['inicio'])){
    $tiempo = time() - $_SESSION['inicio'];
    $id = $_SESSION['visita_id'];

    guardarLog("access.log", "Visita ID: $id | Tiempo en pagina: $tiempo segundos");

    $stmt = $conexion->prepare("UPDATE visitas SET tiempo_segundos = ? WHERE id = ?");
    $stmt->bind_param("ii", $tiempo, $id);
    $stmt->execute();
}

session_destroy();
?>