<?php

// OBTENCIÓN DE USUARIO
function getUsuarioPorEmail($conexionBD, $email) {
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = mysqli_stmt_init($conexionBD);
    
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $fila = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
        
        return ["resultado" => "OK", "datos" => $fila];
    }
    return ["resultado" => "ERROR", "datos" => null];
}

// REGISTRO DE USUARIO
function registrarUsuario($conexionBD, $nombre, $email, $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_stmt_init($conexionBD);
    
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "sss", $nombre, $email, $hash);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return ["resultado" => "OK"];
        }
    }
    
    // Gestión de errores
    if (mysqli_errno($conexionBD) == 1062) {
        return ["resultado" => "ERROR_DUPLICADO"];
    }
    
    return ["resultado" => "ERROR_REGISTRO"];
}
?>