<?php
session_start();
include '../inc/inicializacion.php';
include_once '../inc/plantilla.php';

if (isset($_SESSION['id_usuario'])) { 
    header('Location: ../citas/agenda.php'); 
    exit; 
}

$valores = $_SESSION['login_error']['valores'] ?? [];
unset($_SESSION['login_error']);

cabeceraPlantilla();
?>

<div class="row">
    <div class="col-md-6 col-md-offset-3" style="margin-top: 50px;">
        
        <div style="background: #fff; padding: 30px; border-radius: 6px; box-shadow: 0 1px 15px rgba(0,0,0,0.1);">
            
            <h2 style="margin-top: 0; margin-bottom: 25px; color: #333; font-weight: bold;">
                Acceso Usuarios
            </h2>

            <?php if (isset($_GET['resultado'])): ?>
                <?php
                    $clase = 'alert-danger';
                    $msg = 'Error de acceso.';
                    if ($_GET['resultado'] == 'registro_ok') {
                        $clase = 'alert-success';
                        $msg = '¡Registro completado! Inicia sesión.';
                    } elseif ($_GET['resultado'] == 'logout') {
                        $clase = 'alert-info';
                        $msg = 'Sesión cerrada correctamente.';
                    } elseif ($_GET['resultado'] == 'credenciales_incorrectas') {
                        $msg = 'Email o contraseña incorrectos.';
                    }
                ?>
                <div class="alert <?php echo $clase; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <?php include '../inc/componentes/formulario_login.php'; ?>

        </div>

        <div class="text-center" style="margin-top: 20px;">
            <a href="registro.php" style="color: #666; text-decoration: none;">
                ¿No tienes cuenta? <span style="color: #337ab7;">Regístrate aquí</span>
            </a>
        </div>

    </div>
</div>

<?php piePlantilla(); ?>