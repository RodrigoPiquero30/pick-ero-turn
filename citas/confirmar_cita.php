<?php
include '../inc/inicializacion.php';
// Solo usuarios autenticados pueden entrar aquí
if (!isset($_SESSION['id_usuario'])) { header('Location: ../usuario/login.php?resultado=sin_acceso'); exit; }

$fecha = $_GET['fecha'];
$hora = $_GET['hora'];
cabeceraPlantilla();
?>
<div class="well">
    <h3>Confirmar Reserva</h3>
    <p>Fecha: <strong><?php echo $fecha; ?></strong> | Hora: <strong><?php echo $hora; ?></strong></p>
    
    <form action="../controladores/citas_controlador.php" method="POST">
        <input type="hidden" name="fecha" value="<?php echo $fecha; ?>">
        <input type="hidden" name="hora" value="<?php echo $hora; ?>">
        <input type="hidden" name="accion" value="pedir">
        
        <div class="form-group">
            <label>Motivo de la consulta:</label>
            <input type="text" name="fAsunto" class="form-control" required placeholder="Ej: Revisión general">
        </div>
        
        <button type="submit" class="btn btn-primary">Confirmar Cita</button>
        <a href="agenda.php" class="btn btn-default">Cancelar</a>
    </form>
</div>
<?php piePlantilla(); ?>