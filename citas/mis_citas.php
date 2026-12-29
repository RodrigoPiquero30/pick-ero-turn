<?php

session_start();
include '../inc/inicializacion.php';
include '../inc/modelos/citas_modelo.php';
include '../inc/plantilla.php'; 
include '../inc/funciones.php'; 

if (!isset($_SESSION['id_usuario'])) { header('Location: ../usuario/login.php?resultado=sin_acceso'); exit; }

$filtro = $_GET['filtro'] ?? 'futuras';
$busqueda = $_GET['busqueda'] ?? '';
$res = getCitasUsuario($conexionBD, $_SESSION['id_usuario'], $filtro, $busqueda);
$citas = $res['datos'];

cabeceraPlantilla();
?>

<div class="row">
    <div class="col-md-8 col-md-offset-2">
        
        <h2 class="page-header" style="border-bottom: none; margin-bottom: 30px;">
            Mis Citas
        </h2>

        <?php if (isset($_GET['exito'])): ?>
            <div class="alert alert-success"><span class="glyphicon glyphicon-ok"></span> Acción realizada con éxito.</div>
        <?php endif; ?>

        <div class="well" style="background: #fff; border: 1px solid #ddd; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <form method="GET" class="form-inline" action="mis_citas.php">
                <div class="form-group">
                    <select name="filtro" class="form-control" style="height: 40px;">
                        <option value="futuras" <?php if($filtro=='futuras') echo 'selected'; ?>>Futuras</option>
                        <option value="pasadas" <?php if($filtro=='pasadas') echo 'selected'; ?>>Pasadas</option>
                        <option value="todas" <?php if($filtro=='todas') echo 'selected'; ?>>Todas</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-left: 5px;">
                    <input type="text" name="busqueda" class="form-control" 
                           placeholder="Buscar..." 
                           value="<?php echo comprobar_entrada($busqueda); ?>"
                           style="height: 40px; width: 250px;">
                </div>
                
                <button type="submit" class="btn btn-info" style="height: 40px; margin-left: 5px;">Filtrar</button>
                
                <?php if($filtro != 'futuras' || !empty($busqueda)): ?>
                    <a href="mis_citas.php" class="btn btn-warning" style="height: 40px; margin-left: 5px; color: white; line-height: 25px;">
                        <span class="glyphicon glyphicon-remove-circle"></span> Limpiar
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <br>

        <div class="row">
            <?php if(empty($citas)): ?>
                <div class="col-md-12">
                    <div class="alert alert-warning text-center" style="background: transparent; border: none; color: #777;">
                        No se encontraron citas.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach($citas as $c): 
                    $esFutura = (new DateTime($c['fh']) > new DateTime());
                    $bordeColor = $esFutura ? '#007bff' : '#ccc'; 
                    $tituloColor = $esFutura ? '#0056b3' : '#777';
                ?>
                    <div class="col-md-12">
                        <div style="background: #fff; 
                                    border-left: 6px solid <?php echo $bordeColor; ?>; 
                                    padding: 20px; 
                                    margin-bottom: 20px; 
                                    box-shadow: 0 4px 6px rgba(0,0,0,0.08); 
                                    border-radius: 4px;">
                            
                            <div class="row">
                                <div class="col-xs-9">
                                    <h3 style="margin-top: 0; color: <?php echo $tituloColor; ?>; font-weight: bold;">
                                        <?php echo comprobar_entrada($c['asunto']); ?>
                                    </h3>
                                    <p class="text-muted" style="margin-bottom: 5px; font-size: 15px;">
                                        <span class="glyphicon glyphicon-calendar"></span> <?php echo date('Y-m-d', strtotime($c['fecha'])); ?> 
                                        &nbsp;&nbsp; 
                                        <span class="glyphicon glyphicon-time"></span> <?php echo substr($c['hora_inicio'],0,5); ?>
                                    </p>
                                </div>
                                <div class="col-xs-3 text-right">
                                    <?php if($esFutura): ?>
                                        <form action="../controladores/citas_controlador.php" method="POST" style="margin-top: 10px;">
                                            <input type="hidden" name="id_cita" value="<?php echo $c['id']; ?>">
                                            <input type="hidden" name="accion" value="anular">
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Anular esta cita?');">
                                                Anular
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="label label-default" style="display:inline-block; margin-top: 15px;">Finalizada</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php piePlantilla(); ?>