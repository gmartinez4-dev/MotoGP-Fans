<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: AdminController.php
 * Descripció: Gestiona l'administració dels usuaris,
 * comprova els permisos i permet eliminar comptes.
 */


// Recuperar la sessió automàticament
require_once __DIR__ . '/../Config/RecordarSessio.php';

// Comprovar que l'usuari ha iniciat sessió
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Html_No/Login.php");
    exit;
}

// Incloure la connexió i el model
require_once __DIR__ . '/../Config/conexio.php';
require_once __DIR__ . '/../Model/UserModel.php';

$model = new UserModel($connexio);

// Obtenir les dades de l'administrador
$usuariActual = $model->obtenirPerfil($_SESSION['user_id']);

// Comprovar que l'usuari és administrador
if (!$usuariActual || $usuariActual['rol'] !== 'admin') {
    header("Location: ../Html_Si/Principal_Registrat.php");
    exit;
}

// Eliminar un usuari
if (isset($_POST['eliminar'])) {

    $idEliminar = (int) $_POST['id'];

    // Evitar que l'administrador s'elimini a si mateix
    if ($idEliminar === (int) $_SESSION['user_id']) {
        $_SESSION['missatge_admin'] = "No pots eliminar el teu propi compte.";
    } else {

        if ($model->eliminarUsuari($idEliminar, (int) $_SESSION['user_id'])) {
            $_SESSION['missatge_admin'] = "L'usuari s'ha eliminat correctament.";
        } else {
            $_SESSION['missatge_admin'] = "No s'ha pogut eliminar l'usuari.";
        }
    }

    header("Location: ../Html_Si/Administracio.php");
    exit;
}

// Obtenir tots els usuaris
$usuaris = $model->obtenirTotsUsuaris();

?>