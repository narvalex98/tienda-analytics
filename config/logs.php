<?php
function guardarLog($archivo, $mensaje) {
    $fecha = date("Y-m-d H:i:s");
    $linea = "[$fecha] $mensaje" . PHP_EOL;
    file_put_contents(__DIR__ . "/../logs/$archivo", $linea, FILE_APPEND);
}
?>