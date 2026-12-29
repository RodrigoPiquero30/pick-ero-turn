<?php
function cabeceraPlantilla() {
    $ruta = "";
    if (strpos($_SERVER['SCRIPT_FILENAME'], '/usuario/') !== false || 
        strpos($_SERVER['SCRIPT_FILENAME'], '/citas/') !== false ||
        strpos($_SERVER['SCRIPT_FILENAME'], '/controladores/') !== false) {
        $ruta = "../";
    }

    function esActiva($pagina) {
        return (strpos($_SERVER['PHP_SELF'], $pagina) !== false) ? 'active' : '';
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pick-ero Turn | Gestión de Citas</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $ruta; ?>css/estilos.css">
    <style> body { padding-top: 70px; } </style>
</head>
<body>
<div class="container">
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
                    <span class="sr-only">Menú</span>
                    <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="<?php echo $ruta; ?>citas/agenda.php">Pick-ero Turn</a>
            </div>
            <div id="navbar" class="collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="<?php echo esActiva('agenda.php'); ?>"><a href="<?php echo $ruta; ?>citas/agenda.php">Agenda</a></li>
                    <?php if (isset($_SESSION['id_usuario'])): ?>
                        <li class="<?php echo esActiva('mis_citas.php'); ?>"><a href="<?php echo $ruta; ?>citas/mis_citas.php">Mis Citas</a></li>
                    <?php endif; ?>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <?php if (isset($_SESSION['id_usuario'])): ?>
                        <li><p class="navbar-text">Hola, <strong><?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></strong></p></li>
                        
                        <li>
                            <form action="<?php echo $ruta; ?>controladores/usuario_controlador.php" method="POST" style="margin: 0;">
                                <input type="hidden" name="accion" value="logout">
                                <button type="submit" style="background: none; border: none; padding: 15px; line-height: 20px; color: #777;">
                                    <span class="glyphicon glyphicon-log-out"></span> Salir
                                </button>
                            </form>
                        </li>

                    <?php else: ?>
                        <li class="<?php echo esActiva('login.php'); ?>"><a href="<?php echo $ruta; ?>usuario/login.php"><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
                        <li class="<?php echo esActiva('registro.php'); ?>"><a href="<?php echo $ruta; ?>usuario/registro.php"><span class="glyphicon glyphicon-user"></span> Registro</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <?php if(file_exists(__DIR__ . "/alertas.php")) include_once __DIR__ . "/alertas.php"; ?>
<?php
}

function piePlantilla() {
    $ruta = (strpos($_SERVER['SCRIPT_FILENAME'], '/usuario/') !== false || strpos($_SERVER['SCRIPT_FILENAME'], '/citas/') !== false) ? "../" : "";
?>
    <hr>
    <footer class="text-center text-muted"><p>&copy; 2025 Pick-ero Turn.</p></footer>
</div> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="<?php echo $ruta; ?>js/validacion.js"></script>
<?php if(file_exists(__DIR__ . "/finalizacion.php")) include_once __DIR__ . "/finalizacion.php"; ?>
</body>
</html>
<?php } ?>