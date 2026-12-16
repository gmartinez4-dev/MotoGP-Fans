<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: LogoutController.php
 * Descripció: Gestiona el tancament de sessió,
 * elimina la cookie Recordar-me i revoca el token associat.
 */


session_start();

// Carregar la connexió i el model
require_once __DIR__ . '/../Config/conexio.php';
require_once __DIR__ . '/../Model/UserModel.php';

$model = new UserModel($connexio);

// Comprovar si existeix la cookie de recordar
if (isset($_COOKIE['recordar'])) {

    $parts = explode(':', $_COOKIE['recordar']);

    if (count($parts) === 2) {

        $selector = $parts[0];

        // Eliminar el token de la base de dades
        $model->eliminarToken($selector);
    }

    // Eliminar la cookie del navegador
    $rutaCookie = dirname(dirname($_SERVER['SCRIPT_NAME']));

    setcookie('recordar', '', [
        'expires' => time() - 3600,
        'path' => $rutaCookie,
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
}

// Destruir la sessió
$_SESSION = [];

session_destroy();

// Tornar a la pàgina inicial
header("Location: ../Index.html");
exit;

?>