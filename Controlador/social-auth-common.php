
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: social-auth-common.php
 * Descripció: Centralitza la lògica d'autenticació mitjançant
 * proveïdors socials i la gestió dels comptes d'usuari.
 */




// Iniciar la sessió
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carregar la connexió i el model
require_once __DIR__ . '/../Config/conexio.php';
require_once __DIR__ . '/../Model/UserModel.php';

$model = new UserModel($connexio);

// Funció comuna per gestionar l'inici de sessió social
// Funció comuna per gestionar l'inici de sessió social
function gestionarLoginSocial($proveidor, $perfil) {

    global $model, $connexio;

    // Recuperar les dades del perfil social
    $correu = $perfil->email;
    $nom = $perfil->displayName;
    $socialId = $perfil->identifier;
    $emailVerificat = (bool) ($perfil->emailVerified ?? false);

    // Comprovar que les dades siguin correctes
    if (empty($correu) || empty($socialId)) {
        die("No s'han pogut obtenir les dades del compte social.");
    }

    // Comprovar si existeix un usuari amb aquest correu
    $usuariExistent = $model->userExistsByEmail($correu);

    if ($usuariExistent) {

        $idUsuari = $usuariExistent['id'];

        // Recuperar les dades del compte social existent
        $proveidorActual = $model->getUserSocialProvider($idUsuari);
        $socialIdActual = $model->getUserSocialId($idUsuari);

        // Comprovar si coincideixen el proveïdor i l'identificador
        $mateixCompte = (
            $proveidorActual === $proveidor &&
            $socialIdActual === $socialId
        );

        // Si és un compte diferent, exigir el correu verificat
        if (!$mateixCompte && !$emailVerificat) {

            // Guardar el missatge d'error
            $_SESSION['missatge_login'] = "Aquest correu ja està registrat amb un altre compte o mètode d'inici de sessió.";

            // Tornar al formulari d'inici de sessió
            header("Location: ../../Html_No/Login.php");
            exit;
        }

    } else {

        // Generar un nom d'usuari a partir del nom social
        $nomUsuari = preg_replace('/[^a-zA-Z0-9_]/', '', $nom ?? '');

        if (empty($nomUsuari)) {
            $nomUsuari = strtolower($proveidor) . '_' . substr($socialId, 0, 8);
        }

        // Evitar noms d'usuari duplicats
        $base = substr($nomUsuari, 0, 24);
        $nomUsuari = $base;
        $contador = 1;

        while ($model->existeixUsuari($nomUsuari, $correu)) {
            $nomUsuari = substr($base, 0, 24) . $contador;
            $contador++;
        }

        // Crear el nou usuari social
        $registrat = $model->insertNewSocialUser(
            $nomUsuari,
            $correu,
            $proveidor,
            $socialId
        );

        // Comprovar que el registre s'ha completat
        if (!$registrat) {
            die("No s'ha pogut crear el compte social.");
        }

        // Recuperar l'identificador del nou usuari
        $idUsuari = $connexio->lastInsertId();

        if (!$idUsuari) {
            die("No s'ha pogut recuperar l'identificador del compte.");
        }
    }

    // Recuperar les dades de l'usuari
    $usuari = $model->obtenirUsuariPerId($idUsuari);

    if (!$usuari) {
        die("No s'ha pogut recuperar el compte.");
    }

    // Crear la sessió de l'usuari
    session_regenerate_id(true);
    $_SESSION['user_id'] = $usuari['id'];
    $_SESSION['usuari'] = $usuari['usuari'];

    // Redirigir a la pàgina principal
    header("Location: ../../Html_Si/Principal_Registrat.php");
    exit;
}

?>
