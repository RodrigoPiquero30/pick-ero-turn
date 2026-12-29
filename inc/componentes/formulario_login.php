<form id="form_login" action="../controladores/usuario_controlador.php" method="POST">
    <div class="form-group">
        <label for="fEmail" style="color: #555;">Email</label>
        <input type="email" name="fEmail" id="fEmail" class="form-control input-lg" required 
               placeholder=""
               style="border-radius: 4px;"
               value="<?php echo isset($valores['fEmail']) ? htmlspecialchars($valores['fEmail']) : ''; ?>">
    </div>
    
    <div class="form-group">
        <label for="fPassword" style="color: #555;">Contraseña</label>
        <input type="password" name="fPassword" id="fPassword" class="form-control input-lg" required
               style="border-radius: 4px;">
    </div>
    
    <input type="hidden" name="accion" value="login">
    
    <br>
    
    <button type="submit" class="btn btn-primary btn-lg btn-block" style="border-radius: 4px;">
        Iniciar Sesión
    </button>
</form>