<?php

http_response_code(500);

$codigoError = 500;
$tituloError = 'Error intern del servidor';
$mensajeError = 'S\'ha produït un error inesperat. Torna-ho a provar més tard.';

require_once __DIR__ . '/plantilla.php';

?>