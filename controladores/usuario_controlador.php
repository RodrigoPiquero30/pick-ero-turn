<?php
session_start();

include '../inc/inicializacion.php';
include '../inc/modelos/usuario_modelo.php';
include '../inc/funciones.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $accion = $_POST['accion'] ?? '';

    if ($accion == 'logout') {
        session_destroy();
        $_SESSION = array();
        
        // Redirección 303 
        header("Location: ../usuario/login.php?resultado=logout", true, 303);
        exit;
    }
    
    if (isset($_SESSION['id_usuario'])) {
        header("Location: ../citas/agenda.php", true, 303);
        exit;
    }

    // VALIDACIÓN PARA PROCESAR LOGIN
    if ($accion == 'login') {
        $email = comprobar_entrada($_POST['fEmail']);
        $password = $_POST['fPassword']; 

        // Busqueda del usuario en la BD
        $resultado = getUsuarioPorEmail($conexionBD, $email);

        if ($resultado['resultado'] == 'OK' && $resultado['datos']) {
            $usuario = $resultado['datos'];
            // Verificación de la contraseña
            if (password_verify($password, $usuario['password'])) {
                $_SESSION['id_usuario'] = $usuario['id'];
                $_SESSION['nombre_usuario'] = $usuario['nombre'];
                
                // Redirección 303
                header("Location: ../citas/agenda.php", true, 303);
                exit;
            }
        }

        $_SESSION['login_error']['valores'] = $_POST; 
        header("Location: ../usuario/login.php?resultado=credenciales_incorrectas", true, 303);
        exit;
    }

    // PROCESO DE REGISTRO
    if ($accion == 'registrar') {
        $nombre = comprobar_entrada($_POST['fNombre']);
        $email = comprobar_entrada($_POST['fEmail']);
        $password = $_POST['fPassword'];

        if (!preg_match("/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/", $nombre)) {
            $_SESSION['reg_error']['valores'] = $_POST;
            header("Location: ../usuario/registro.php?resultado=nombre_invalido", true, 303);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['reg_error']['valores'] = $_POST;
            header("Location: ../usuario/registro.php?resultado=email_invalido", true, 303);
            exit;
        }

        if (strlen($password) < 4) {
            $_SESSION['reg_error']['valores'] = $_POST;
            header("Location: ../usuario/registro.php?resultado=password_corto", true, 303);
            exit;
        }

        $res = registrarUsuario($conexionBD, $nombre, $email, $password);

        if ($res['resultado'] == 'OK') {
            header("Location: ../usuario/login.php?resultado=registro_ok", true, 303);
        } elseif ($res['resultado'] == 'ERROR_DUPLICADO') {
            $_SESSION['reg_error']['valores'] = $_POST;
            header("Location: ../usuario/registro.php?resultado=email_duplicado", true, 303);
        } else {
            header("Location: ../usuario/registro.php?resultado=error", true, 303);
        }
        exit;
    }
}

header("Location: ../usuario/login.php", true, 303);
exit;
?>