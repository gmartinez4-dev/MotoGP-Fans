
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: google.php
 * Descripció: Gestiona l'autenticació dels usuaris mitjançant Google
 * utilitzant la biblioteca HybridAuth.
 */


// Carregar la biblioteca HybridAuth
require_once __DIR__ . '/../../vendor/autoload.php';

// Carregar la configuració comuna
require_once __DIR__ . '/../social-auth-common.php';

// Recuperar les credencials de Google
$credencials = require __DIR__ . '/../../Config/social-auth.php';

// Configurar la connexió amb Google
$config = [
    'callback' => 'http://localhost/Diseny/Pagina_MGP/Controlador/oauth/google.php',
    'keys' => [
        'id' => $credencials['google']['id'],
        'secret' => $credencials['google']['secret']
    ],
    'authorize_url_parameters' => [
        'prompt' => 'select_account'
    ]
];

try {

    // Crear el proveïdor de Google
    $google = new Hybridauth\Provider\Google($config);

    // Iniciar o completar l'autenticació
    $google->authenticate();

    // Recuperar el perfil de l'usuari
    $perfil = $google->getUserProfile();

    // Gestionar l'inici de sessió
    gestionarLoginSocial('Google', $perfil);

} catch (Exception $e) {

    // Mostrar un missatge si hi ha algun error
    die("No s'ha pogut iniciar la sessió amb Google: " . htmlspecialchars($e->getMessage()));

}

?>
