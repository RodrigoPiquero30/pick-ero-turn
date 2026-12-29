<?php
if (isset($_GET['resultado'])) {
    $r = $_GET['resultado'];
    if ($r == 'registro_ok') echo '<div class="alert alert-success">Registro exitoso. Inicie sesión.</div>';
    if ($r == 'cita_ok') echo '<div class="alert alert-success">Cita confirmada.</div>';
    if ($r == 'anulada') echo '<div class="alert alert-info">Cita anulada correctamente.</div>';
    if ($r == 'error') echo '<div class="alert alert-danger">Ocurrió un error. Inténtelo de nuevo.</div>';
    if ($r == 'ocupado') echo '<div class="alert alert-warning">Ese horario ya no está disponible.</div>';
    if ($r == 'login_error') echo '<div class="alert alert-danger">Credenciales incorrectas.</div>';
    if ($r == 'sin_acceso') echo '<div class="alert alert-warning">Debe iniciar sesión para reservar.</div>';
}
?>