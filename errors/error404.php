<?php

http_response_code(404);

$codigoError = 404;
$tituloError = 'Pàgina no trobada';
$mensajeError = 'La pàgina que busques no existeix o ha estat moguda.';

require_once __DIR__ . '/plantilla.php';

?>
