<?php

// OBTENCIÓN DE SLOTS DISPONIBLES
function getSlotsDia($conexionBD, $fecha) {
    // Validación del fin de semana
    if (date('N', strtotime($fecha)) >= 6) {
        return ["resultado" => "OK", "datos" => []];
    }

    $slots = [];
    $inicio = new DateTime('08:30'); // Hora apertura
    $fin = new DateTime('20:00');    // Hora cierre
    $inter = new DateInterval('PT30M'); // Intervalo de 30 min

    $ahora = new DateTime();
    $fechaSolicitada = new DateTime($fecha);
    $hoyMediaNoche = new DateTime('today');

    // Verificación de fecha anterior
    if ($fechaSolicitada < $hoyMediaNoche) {
        return ["resultado" => "OK", "datos" => []];
    }

    $esHoy = ($ahora->format('Y-m-d') === $fechaSolicitada->format('Y-m-d'));

    // Generación de SLOTS
    while ($inicio <= $fin) {
        $horaStr = $inicio->format('H:i:s');
        
        if ($esHoy) {
            $horaSlot = new DateTime($fecha . ' ' . $horaStr);
            if ($horaSlot < $ahora) {
                $inicio->add($inter);
                continue; 
            }
        }

        $slots[$horaStr] = 'libre';
        $inicio->add($inter);
    }

    // Consulta de huecos ocupados en BD
    $stmt = mysqli_stmt_init($conexionBD);
    if (mysqli_stmt_prepare($stmt, "SELECT hora_inicio FROM citas WHERE fecha = ?")) {
        mysqli_stmt_bind_param($stmt, "s", $fecha);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($res)) {
            if (isset($slots[$row['hora_inicio']])) {
                $slots[$row['hora_inicio']] = 'ocupado';
            }
        }
        mysqli_stmt_close($stmt);
    }

    return ["resultado" => "OK", "datos" => $slots];
}

// OBTENCIÓN DE CITAS DE USUARIO
function getCitasUsuario($conexionBD, $id_usuario, $filtro, $busqueda) {
    $sql = "SELECT id, fecha, hora_inicio, asunto, CONCAT(fecha, ' ', hora_inicio) as fh FROM citas WHERE id_usuario = ?";
    $tipos = "i";
    $params = [$id_usuario];

    if ($filtro == 'futuras') {
        $sql .= " AND CONCAT(fecha, ' ', hora_inicio) > NOW()";
    } elseif ($filtro == 'pasadas') {
        $sql .= " AND CONCAT(fecha, ' ', hora_inicio) <= NOW()";
    }

    if (!empty($busqueda)) {
        $sql .= " AND asunto LIKE ?";
        $tipos .= "s";
        $params[] = "%" . $busqueda . "%";
    }

    $sql .= " ORDER BY fecha DESC, hora_inicio ASC";
    
    $stmt = mysqli_stmt_init($conexionBD);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, $tipos, ...$params);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $datos = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $datos[] = $row;
        }
        mysqli_stmt_close($stmt);
        return ["resultado" => "OK", "datos" => $datos];
    }
    return ["resultado" => "ERROR", "datos" => []];
}

// CREACIÓN DE RESERVA
function crearCita($conexionBD, $id_usuario, $fecha, $hora, $asunto) {
    $sql = "INSERT INTO citas (id_usuario, fecha, hora_inicio, asunto) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_stmt_init($conexionBD);
    
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "isss", $id_usuario, $fecha, $hora, $asunto);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ["resultado" => "OK"];
        }
    }
    
    // GESTIÓN DE ERRORES DE SEGURIDAD
    $error_code = mysqli_errno($conexionBD);
    
    if ($error_code == 1062) {
        return ["resultado" => "ERROR_DUPLICADO"];
    }
    
    if ($error_code == 1644 || $error_code == 45000) {
        return ["resultado" => "ERROR_FECHA_PASADA"];
    }
    
    return ["resultado" => "ERROR_CITA"];
}

// CANCELACIÓN DE CITA 
function anularCita($conexionBD, $id_cita, $id_usuario) {
    $sql = "DELETE FROM citas WHERE id = ? AND id_usuario = ?";
    $stmt = mysqli_stmt_init($conexionBD);
    
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $id_cita, $id_usuario);
        mysqli_stmt_execute($stmt);
        
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            mysqli_stmt_close($stmt);
            return ["resultado" => "OK"];
        }
    }
    return ["resultado" => "ERROR"];
}
?>