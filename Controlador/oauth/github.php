
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: github.php
 * Descripció: Gestiona l'autenticació dels usuaris mitjançant GitHub
 * utilitzant la biblioteca HybridAuth.
 */


// Carregar la biblioteca HybridAuth
require_once __DIR__ . '/../../vendor/autoload.php';

// Carregar la configuració comuna
require_once __DIR__ . '/../social-auth-common.php';

// Recuperar les credencials de GitHub
$credencials = require __DIR__ . '/../../Config/social-auth.php';

// Configurar la connexió amb GitHub
$config = [
    'callback' => 'http://localhost/Diseny/Pagina_MGP/Controlador/oauth/github.php',
    'keys' => [
        'id' => $credencials['github']['id'],
        'secret' => $credencials['github']['secret']
    ]
];

try {

    // Crear el proveïdor de GitHub
    $github = new Hybridauth\Provider\GitHub($config);

    
    
    // Iniciar o completar l'autenticació
    $github->authenticate();

    // Recuperar el perfil de l'usuari
    $perfil = $github->getUserProfile();

    // Recuperar els correus electrònics de GitHub
    $correus = $github->apiRequest('user/emails');

    // Buscar el correu principal i verificat
    $correuVerificat = null;

    foreach ($correus as $correu) {

        if (!empty($correu->primary) && !empty($correu->verified)) {
            $correuVerificat = $correu->email;
            break;
        }
    }

    // Actualitzar el perfil amb el correu verificat
    if ($correuVerificat !== null) {

        $perfil->email = $correuVerificat;
        $perfil->emailVerified = $correuVerificat;

    } else {

        // Tornar al formulari si no hi ha cap correu verificat
        $_SESSION['missatge_login'] = "El compte de GitHub no té cap correu principal verificat.";

        header("Location: ../../Html_No/Login.php");
        exit;
    }

    // Gestionar l'inici de sessió
    gestionarLoginSocial('GitHub', $perfil);

} catch (Exception $e) {

    // Mostrar un missatge si hi ha algun error
    die("No s'ha pogut iniciar la sessió amb GitHub: " . htmlspecialchars($e->getMessage()));

}

?>
