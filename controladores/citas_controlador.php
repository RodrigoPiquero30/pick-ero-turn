<?php

session_start();

include '../inc/inicializacion.php';
include '../inc/modelos/citas_modelo.php'; 
include '../inc/funciones.php'; 

// Seguridad para solo usuarios logueados
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../usuario/login.php", true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    
    // PETICIÓN DE CITA
    if ($accion == 'pedir') {
        
        if (empty($_POST['fecha']) || empty($_POST['hora']) || empty($_POST['fAsunto'])) {
            header("Location: ../citas/agenda.php?error=campos_vacios", true, 303);
            exit;
        }

        $fecha = $_POST['fecha'];
        
        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$fechaObj || $fechaObj->format('Y-m-d') !== $fecha) {
            header("Location: ../citas/agenda.php?error=fecha_invalida", true, 303);
            exit;
        }

        $hora = $_POST['hora']; 
        
        $horasValidas = [];
        $inicio = new DateTime('08:30'); 
        $fin = new DateTime('20:00');    
        $intervalo = new DateInterval('PT30M'); 

        while ($inicio <= $fin) {
            $horasValidas[] = $inicio->format('H:i');   
            $horasValidas[] = $inicio->format('H:i:s'); 
            $inicio->add($intervalo);
        }

        if (!in_array($hora, $horasValidas)) {
            header("Location: ../citas/agenda.php?error=hora_invalida_hack", true, 303);
            exit;
        }

        $asunto = comprobar_entrada($_POST['fAsunto']);

        $id_usuario = $_SESSION['id_usuario'];
        
        // Creación de la cita
        $res = crearCita($conexionBD, $id_usuario, $fecha, $hora, $asunto);
        
        if ($res['resultado'] == 'OK') {
            header("Location: ../citas/mis_citas.php?exito=cita_ok", true, 303);
        } elseif ($res['resultado'] == 'ERROR_DUPLICADO') {
            header("Location: ../citas/agenda.php?error=ocupado&fecha=$fecha", true, 303);
        } elseif ($res['resultado'] == 'ERROR_FECHA_PASADA') {
            header("Location: ../citas/agenda.php?error=fecha_pasada&fecha=$fecha", true, 303);
        } else {
            header("Location: ../citas/agenda.php?error=desconocido&fecha=$fecha", true, 303);
        }
        exit;
    }
    
    // ANULACIÓN DE CITA
    if ($accion == 'anular') {
        if (empty($_POST['id_cita'])) {
            header("Location: ../citas/mis_citas.php?error=error_datos", true, 303);
            exit;
        }

        $id_cita = $_POST['id_cita'];
        $res = anularCita($conexionBD, $id_cita, $_SESSION['id_usuario']);
        
        if ($res['resultado'] == 'OK') {
            header("Location: ../citas/mis_citas.php?exito=anulada", true, 303);
        } else {
            header("Location: ../citas/mis_citas.php?error=no_anulada", true, 303);
        }
        exit;
    }
}

header("Location: ../citas/agenda.php", true, 303);
exit;
?>