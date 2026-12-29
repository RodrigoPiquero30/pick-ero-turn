<?php
if (isset($conexionBD)) mysqli_close($conexionBD);
ob_end_flush();
?>