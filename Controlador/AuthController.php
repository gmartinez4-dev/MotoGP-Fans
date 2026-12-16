
<?php

/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: AuthController.php
 * Descripció: Gestiona el registre d'usuaris i l'inici de sessió,
 * incloent-hi la verificació reCAPTCHA i l'opció Recordar-me.
 */

session_start();

// Incloem la connexió i el model
require_once __DIR__ . '/../Config/conexio.php';
require_once __DIR__ . '/../Model/UserModel.php';

$model = new UserModel($connexio);

// Comprovem que la petició sigui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../Index.html");
    exit;
}

$accio = $_POST['accio'] ?? '';

// REGISTRE
if ($accio === 'registre') {

    $usuari = trim($_POST['usuari'] ?? '');
    $correu = trim($_POST['correu'] ?? '');
    $contrasenya = $_POST['contrasenya'] ?? '';
    $data = $_POST['data-naixement'] ?? '';

    // Comprovem que els camps no estiguin buits
    if ($usuari === '' || $correu === '' ||
        $contrasenya === '' || $data === '') {
        die("Tots els camps són obligatoris.");
    }

    // Validem la longitud del nom d'usuari
    if (strlen($usuari) < 3 || strlen($usuari) > 30) {
        die("El nom d'usuari ha de tenir entre 3 i 30 caràcters.");
    }

    // Validem el format de la contrasenya
    $patro = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/';

    if (!preg_match($patro, $contrasenya)) {
        die("La contrasenya ha de tenir 8 caràcters com a mínim, una majúscula, una minúscula, un número i un símbol.");
    }

    // Validem el correu electrònic
    if (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        die("El correu electrònic no és vàlid.");
    }

    // Comprovem si l'usuari ja existeix
    if ($model->existeixUsuari($usuari, $correu)) {
        die("Aquest nom d'usuari o correu ja està registrat.");
    }

    // Encriptem la contrasenya
    $hash = password_hash($contrasenya, PASSWORD_DEFAULT);

    // Guardem l'usuari
    try {
        $model->registrarUsuari($usuari, $correu, $hash, $data);

        // Creem la sessió de l'usuari
        session_regenerate_id(true);

        $_SESSION['user_id'] = $connexio->lastInsertId();
        $_SESSION['usuari'] = $usuari;

        // Redirigim a la pàgina principal registrada
        header("Location: ../Html_Si/Principal_Registrat.php");
        exit;

    } catch (PDOException $e) {
        die("No s'ha pogut completar el registre.");
    }
}


// INICI DE SESSIÓ
if ($accio === 'login') {

    $usuari = trim($_POST['usuari'] ?? '');
    $contrasenya = $_POST['contrasenya'] ?? '';

    if ($usuari === '' || $contrasenya === '') {
        die("Has d'omplir tots els camps.");
    }

    // Carregar les claus de reCAPTCHA
    require_once __DIR__ . '/../Config/recaptcha.php';

    // Comprovar si ja s'han fet 3 intents fallits
    if (isset($_SESSION['intentos_login']) &&
        $_SESSION['intentos_login'] >= 3) {

        $captcha = $_POST['g-recaptcha-response'] ?? '';

        if ($captcha === '') {
            die("Has de completar el reCAPTCHA.");
        }

        // Verificar la resposta amb Google
        $dadesVerificacio = [
            'secret' => RECAPTCHA_SECRET_KEY,
            'response' => $captcha
        ];

        $opcions = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($dadesVerificacio),
                'timeout' => 10
            ]
        ];

        $context = stream_context_create($opcions);

        $resposta = file_get_contents(
            'https://www.google.com/recaptcha/api/siteverify',
            false,
            $context
        );

        if ($resposta === false) {
            die("No s'ha pogut verificar el reCAPTCHA.");
        }

        $resultat = json_decode($resposta, true);

        if (empty($resultat['success'])) {
            die("El reCAPTCHA no és correcte. Torna-ho a provar.");
        }
    }

    // Comprovar les dades de l'usuari
    $dadesUsuari = $model->obtenirUsuari($usuari);

    if ($dadesUsuari &&
    !empty($dadesUsuari['contrasenya']) &&
    password_verify($contrasenya, $dadesUsuari['contrasenya'])) {

        // Reiniciar el comptador d'intents
        unset($_SESSION['intentos_login']);

        session_regenerate_id(true);

        $_SESSION['user_id'] = $dadesUsuari['id'];
        $_SESSION['usuari'] = $dadesUsuari['usuari'];

        // Eliminar un token anterior del navegador
        if (isset($_COOKIE['recordar'])) {

            $parts = explode(':', $_COOKIE['recordar']);

            if (count($parts) === 2) {
                $model->eliminarToken($parts[0]);
            }
        }

        // Esborrar la cookie anterior
        $rutaCookie = dirname(dirname($_SERVER['SCRIPT_NAME']));

        setcookie('recordar', '', [
            'expires' => time() - 3600,
            'path' => $rutaCookie,
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax'
        ]);

        // Comprovar si l'usuari ha marcat Recordar-me
        if (isset($_POST['recordar'])) {

            $selector = bin2hex(random_bytes(12));
            $token = bin2hex(random_bytes(32));

            $tokenHash = hash('sha256', $token);

            $caducitat = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60));

            $model->guardarToken(
                $dadesUsuari['id'],
                $selector,
                $tokenHash,
                $caducitat
            );

            $valorCookie = $selector . ':' . $token;

            setcookie('recordar', $valorCookie, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => $rutaCookie,
                'httponly' => true,
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'samesite' => 'Lax'
            ]);
        }

        header("Location: ../Html_Si/Principal_Registrat.php");
        exit;

        } else {

        // Augmentar el comptador d'intents fallits
        $_SESSION['intentos_login'] = ($_SESSION['intentos_login'] ?? 0) + 1;

        // Guardar el missatge per mostrar-lo al formulari
        $_SESSION['missatge_login'] = "El nom d'usuari o la contrasenya són incorrectes.";

        // Tornar al formulari de login
        header("Location: ../Html_No/Login.php");
        exit;
    }
}

// Si l'acció no és vàlida
header("Location: ../Index.html");
exit;

?>
