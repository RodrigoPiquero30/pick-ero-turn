<?php

include '../inc/inicializacion.php';
include '../inc/modelos/citas_modelo.php';

header('Content-Type: application/json');
ini_set('display_errors', 0);

try {

    $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
    $resultado = getSlotsDia($conexionBD, $fecha);
    echo json_encode($resultado);

} catch (Exception $e) {
    echo json_encode([
        "resultado" => "ERROR",
        "mensaje" => "Excepción en el servidor"
    ]);
}
?>