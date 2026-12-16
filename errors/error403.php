<?php

http_response_code(403);

$codigoError = 403;
$tituloError = 'Accés prohibit';
$mensajeError = 'No tens permisos per accedir a aquesta pàgina.';

require_once __DIR__ . '/plantilla.php';

?>
