<?php
function comprobar_entrada($dato) {
    if (isset($dato)) {
        $dato = trim($dato);
        $dato = stripslashes($dato);
        $dato = htmlspecialchars($dato);
        return $dato;
    }
    return "";
}
?>