<?php

http_response_code(405);

$codigoError = 405;
$tituloError = 'Mètode no permès';
$mensajeError = 'El mètode HTTP utilitzat no està permès per a aquesta pàgina.';

require_once __DIR__ . '/plantilla.php';

?>
