<?php
session_start();
include '../inc/inicializacion.php';
include_once '../inc/plantilla.php';

if (isset($_SESSION['id_usuario'])) { header('Location: ../citas/agenda.php'); exit; }

$valores = $_SESSION['reg_error']['valores'] ?? [];
unset($_SESSION['reg_error']);

cabeceraPlantilla();
?>
<div class="row">
    <div class="col-md-6 col-md-offset-3" style="margin-top: 30px;">
        <?php if (isset($_GET['resultado'])): ?>
            <div class="alert alert-danger">
                <?php 
                    $msgs = [
                        'email_invalido' => "Formato de email incorrecto.",
                        'password_corto' => "Contraseña muy corta.",
                        'email_duplicado' => "Ese email ya está registrado.",
                        'error' => "Error desconocido."
                    ];
                    echo $msgs[$_GET['resultado']] ?? "Error en el registro.";
                ?>
            </div>
        <?php endif; ?>
        <?php include '../inc/componentes/formulario_registro.php'; ?>
        <div class="text-center" style="margin-top: 15px;"><a href="login.php">¿Ya tienes cuenta? Inicia sesión</a></div>
    </div>
</div>
<?php piePlantilla(); ?>