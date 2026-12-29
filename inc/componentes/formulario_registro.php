<div class="well">
    <h3>Nuevo Registro</h3>
    <form id="form_registro" action="../controladores/usuario_controlador.php" method="POST">
        <div class="form-group">
            <label>Nombre Completo</label>
            <input type="text" name="fNombre" id="fNombre" class="form-control" required 
                   value="<?php echo isset($valores['fNombre']) ? htmlspecialchars($valores['fNombre']) : ''; ?>">
            <span id="nombre_error" class="text-danger" style="display:none">Solo letras y espacios</span>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="fEmail" id="fEmail" class="form-control" required 
                   value="<?php echo isset($valores['fEmail']) ? htmlspecialchars($valores['fEmail']) : ''; ?>">
            <span id="email_error" class="text-danger" style="display:none">Email inválido</span>
        </div>
        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="fPassword" id="fPassword" class="form-control" required>
        </div>
        <input type="hidden" name="accion" value="registrar">
        <button type="submit" class="btn btn-success btn-block">Registrarse</button>
    </form>
</div>