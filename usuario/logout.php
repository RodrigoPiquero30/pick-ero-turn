<?php
include '../inc/inicializacion.php';
session_unset();
session_destroy();
header('Location: login.php');
?>