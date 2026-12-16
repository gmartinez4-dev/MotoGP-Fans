<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: RecordarSessio.php
 * Descripció: Recupera automàticament la sessió dels usuaris
 * que han activat l'opció Recordar-me.
 */


// Iniciar la sessió si encara no està iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carregar la connexió i el model
require_once __DIR__ . '/conexio.php';
require_once __DIR__ . '/../Model/UserModel.php';

$modelUsuari = new UserModel($connexio);

// Si ja hi ha una sessió iniciada, no cal recuperar-la
if (isset($_SESSION['user_id'])) {
    return;
}

// Comprovar si existeix la cookie de recordar
if (!isset($_COOKIE['recordar'])) {
    return;
}

// Separar el selector i el token
$parts = explode(':', $_COOKIE['recordar']);

if (count($parts) !== 2) {
    return;
}

$selector = $parts[0];
$token = $parts[1];

// Comprovar el format dels valors
if (!preg_match('/^[a-f0-9]{24}$/', $selector) ||
    !preg_match('/^[a-f0-9]{64}$/', $token)) {
    return;
}

// Buscar el token a la base de dades
$tokenGuardat = $modelUsuari->obtenirToken($selector);

// Comprovar que existeix i que coincideix
if (!$tokenGuardat) {
    return;
}

$tokenHash = hash('sha256', $token);

if (!hash_equals($tokenGuardat['token_hash'], $tokenHash)) {
    return;
}

// Recuperar les dades de l'usuari
$usuari = $modelUsuari->obtenirUsuariPerId($tokenGuardat['user_id']);

if (!$usuari) {
    $modelUsuari->eliminarToken($selector);
    return;
}

// Crear una nova sessió
session_regenerate_id(true);

$_SESSION['user_id'] = $usuari['id'];
$_SESSION['usuari'] = $usuari['usuari'];

?>