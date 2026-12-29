<?php
session_start();
include '../inc/inicializacion.php';
include '../inc/plantilla.php';

$fecha_sel = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

cabeceraPlantilla();
?>

<div class="row" style="margin-top: 30px; margin-bottom: 50px;">

    <div class="col-md-4">
        <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
            
            <h3 style="margin-top: 0; color: #333; font-weight: bold; margin-bottom: 15px;">
                <span class="glyphicon glyphicon-calendar" style="color: #0056b3;"></span> 
                Reserva tu Cita
            </h3>
            
            <p class="text-muted" style="font-size: 14px; margin-bottom: 25px;">
                Selecciona una fecha para ver disponibilidad.
            </p>

            <div class="form-group">
                <label style="color: #777; font-size: 12px; text-transform: uppercase; font-weight: bold;">Fecha</label>
                <input type="date" id="selector-fecha" class="form-control input-lg" 
                       value="<?php echo $fecha_sel; ?>" min="<?php echo date('Y-m-d'); ?>"
                       style="border-radius: 6px; height: 45px; border: 1px solid #ddd;">
            </div>
            
            <hr style="margin-top: 25px; margin-bottom: 25px; border-color: #f0f0f0;">
            
            <div style="background: #f9f9f9; padding: 15px; border-radius: 6px;">
                <p style="margin-bottom: 5px; color: #0056b3;">
                    <span class="glyphicon glyphicon-time"></span> <strong>Horario de Atención:</strong>
                </p>
                <p style="margin: 0; padding-left: 20px; color: #555; font-size: 13px;">
                    Lunes a Viernes<br>
                    08:30h - 20:00h
                </p>
            </div>

        </div>
    </div>

    <div class="col-md-8">
        <div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); min-height: 400px;">
            
            <div style="border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 25px;">
                <h2 style="margin: 0; color: #333; font-weight: bold;">Agenda Disponible</h2>
            </div>
            
            <div id="slots-container" class="row text-center">
                <p class="text-muted" style="padding: 40px;">Cargando disponibilidad...</p>
            </div>

        </div>
    </div>
</div>

<div id="modalReserva" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 8px;">
      <div class="modal-header" style="background: #f5f5f5; border-radius: 8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" style="font-weight: bold;">Confirmar Reserva</h4>
      </div>
      <div class="modal-body" style="padding: 25px;">
        
        <form id="form_reserva" action="../controladores/citas_controlador.php" method="POST">
            <input type="hidden" name="accion" value="pedir">
            <input type="hidden" name="fecha" id="modal_fecha">
            <input type="hidden" name="hora" id="modal_hora">
            
            <div class="alert alert-info" style="border-radius: 6px;">
                Reserva para el día <strong id="txt_fecha"></strong> a las <strong id="txt_hora"></strong>
            </div>
            
            <div class="form-group">
                <label>Asunto de la cita:</label>
                <input type="text" name="fAsunto" id="fAsunto" class="form-control input-lg" required 
                       placeholder="Ej: Renovación DNI, Consulta..." style="border-radius: 4px;">
                
                <span id="asunto_error" class="text-danger" style="display:none; font-size:12px; margin-top:5px; display:block;">
                    Por favor, escribe un asunto.
                </span>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg btn-block" style="border-radius: 4px; margin-top: 20px;">
                Confirmar Reserva
            </button>
        </form>

      </div>
    </div>
  </div>
</div>

<script>
    var usuarioLogueado = <?php echo isset($_SESSION['id_usuario']) ? 'true' : 'false'; ?>;
</script>

<?php piePlantilla(); ?>