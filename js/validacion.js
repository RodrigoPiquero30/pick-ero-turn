
$(document).ready(function() {

    // 1. CARGA INICIAL
    if ($('#selector-fecha').length > 0) {
        var fechaInicial = $('#selector-fecha').val();
        cargarSlots(fechaInicial);
    }

    // 2. DETECCIÓN DE CAMBIO DE FECHA
    $('#selector-fecha').change(function() {
        var fecha = $(this).val();
        cargarSlots(fecha);
    });

    // 3. FUNCIÓN PRINCIPAL PARA CARGAR SLOTS TEMPORALES
    function cargarSlots(fecha) {
        var container = $('#slots-container');
        container.html('<div class="col-md-12 text-center text-muted" style="padding:40px">Cargando...</div>');

        var hoy = new Date();
        hoy.setHours(0,0,0,0);
        var partes = fecha.split('-');
        var fSel = new Date(partes[0], partes[1] - 1, partes[2]);

        if (fSel < hoy) {
            container.html(`
                <div class="col-md-12">
                    <div class="alert alert-danger text-center" style="margin-top:20px">
                        <strong>Fecha pasada</strong><br>
                        Ese día ya pasó. Selecciona una fecha futura.
                    </div>
                </div>
            `);
            return;
        }

        $.ajax({
            url: '../controladores/slots_json.php',
            type: 'GET',
            data: { fecha: fecha },
            dataType: 'json',
            success: function(response) {
                container.empty();

                if (response.resultado === 'OK') {
                    var slots = response.datos;
                    var hayHuecos = false;

                    $.each(slots, function(hora, estado) {
                        hayHuecos = true;
                        var horaCorta = hora.substring(0, 5); 
                        
                        var btnClass = (estado === 'libre') ? 'btn-info' : 'btn-danger';
                        var disabled = (estado === 'libre') ? '' : 'disabled';
                        var clickEvent = (estado === 'libre') ? 'onclick="abrirModal(\''+fecha+'\', \''+horaCorta+'\')"' : '';
                        var styleExtra = (estado === 'libre') 
                            ? '' 
                            : 'opacity: 1 !important; cursor: not-allowed; background-color: #d9534f; border-color: #d43f3a; color: white !important;';

                        var html = `
                            <div class="col-md-2 col-sm-3 col-xs-4" style="margin-bottom: 15px;">
                                <button type="button" class="btn ${btnClass} btn-block" ${disabled} ${clickEvent} 
                                        style="border-radius: 25px; padding: 10px 0; font-weight: bold; color: white; ${styleExtra}">
                                    ${horaCorta}
                                </button>
                            </div>
                        `;
                        container.append(html);
                    });

                    if (!hayHuecos) {
                        container.html('<div class="col-md-12"><div class="alert alert-warning text-center">No hay citas disponibles.</div></div>');
                    }
                } else {
                    container.html('<div class="col-md-12"><div class="alert alert-danger text-center">Error: ' + response.mensaje + '</div></div>');
                }
            },
            error: function(xhr) {
                container.html('<div class="col-md-12"><div class="alert alert-danger text-center">Error de conexión.</div></div>');
            }
        });
    }

    // 4. VALIDACIÓN DE REGISTRO 
    $('#form_registro').submit(function() {
        var ok = true;
        if (!/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/.test($('#fNombre').val())) {
            $('#nombre_error').show(); ok = false;
        } else { $('#nombre_error').hide(); }

        if ($('#fEmail').val().indexOf('@') === -1) {
            $('#email_error').show(); ok = false;
        } else { $('#email_error').hide(); }
        return ok;
    });

    // 5. VALIDACIÓN DE RESERVA 
    $('#form_reserva').submit(function(e) {
        var asunto = $('#fAsunto').val().trim();
        
        $('#asunto_error').hide(); 
        $('#fAsunto').css('border', '');

        if (asunto === "") {
            $('#asunto_error').show();
            $('#fAsunto').css('border', '1px solid red');
            return false; 
        }
        return true; 
    });
});

// 6. FUNCIÓN GLOBAL MODAL
function abrirModal(fecha, hora) {
    if (typeof usuarioLogueado !== 'undefined' && !usuarioLogueado) {
        if(confirm("Para reservar cita necesitas iniciar sesión. ¿Ir al Login?")) {
            window.location.href = "../usuario/login.php";
        }
        return;
    }
    $('#modal_fecha').val(fecha);
    $('#modal_hora').val(hora);
    $('#txt_fecha').text(fecha);
    $('#txt_hora').text(hora);
    $('#fAsunto').val('');
    $('#asunto_error').hide();
    $('#fAsunto').css('border', '');

    $('#modalReserva').modal('show');
}