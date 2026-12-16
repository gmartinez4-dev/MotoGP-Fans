
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: PerfilController.php
 * Descripció: Gestiona les dades i les modificacions del perfil
 * dels usuaris registrats.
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

// Guardar els canvis del perfil
if (isset($_POST['actualitzar'])) {

    $id = $_SESSION['user_id'];
    $usuariNou = trim($_POST['usuari'] ?? '');
    $correuNou = trim($_POST['correu'] ?? '');
    $dataNova = $_POST['data_naixement'] ?? '';

    // Comprovar que tots els camps estan omplerts
    if ($usuariNou === '' || $correuNou === '' || $dataNova === '') {
        $_SESSION['missatge_perfil'] = "Has d'omplir tots els camps.";
        header("Location: ../Html_Si/Perfil.php");
        exit;
    }

    // Comprovar que el correu és vàlid
    if (!filter_var($correuNou, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['missatge_perfil'] = "El correu electrònic no és vàlid.";
        header("Location: ../Html_Si/Perfil.php");
        exit;
    }

    // Comprovar que la data és correcta
    $dataComprovada = DateTime::createFromFormat('!Y-m-d', $dataNova);

    if (!$dataComprovada || $dataComprovada->format('Y-m-d') !== $dataNova) {
        $_SESSION['missatge_perfil'] = "La data de naixement no és vàlida.";
        header("Location: ../Html_Si/Perfil.php");
        exit;
    }

    // Comprovar que el nom i el correu no pertanyen a un altre usuari
    if ($model->existeixAltreUsuari($usuariNou, $correuNou, $id)) {
        $_SESSION['missatge_perfil'] = "El nom d'usuari o el correu ja estan utilitzats.";
        header("Location: ../Html_Si/Perfil.php");
        exit;
    }

    // Actualitzar les dades personals
    if (!$model->actualitzarPerfil($id, $usuariNou, $correuNou, $dataNova)) {
        $_SESSION['missatge_perfil'] = "No s'han pogut guardar els canvis.";
        header("Location: ../Html_Si/Perfil.php");
        exit;
    }

    $_SESSION['usuari'] = $usuariNou;

    // Comprovar si s'ha seleccionat una fotografia
    if (isset($_FILES['foto_perfil']) &&
        $_FILES['foto_perfil']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['foto_perfil']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['missatge_perfil'] = "Hi ha hagut un error en pujar la fotografia.";
            header("Location: ../Html_Si/Perfil.php");
            exit;
        }

        // Comprovar la mida màxima: 2 MB
        if ($_FILES['foto_perfil']['size'] > 2 * 1024 * 1024) {
            $_SESSION['missatge_perfil'] = "La fotografia no pot superar els 2 MB.";
            header("Location: ../Html_Si/Perfil.php");
            exit;
        }

        // Comprovar el tipus real de la imatge
        $imatge = getimagesize($_FILES['foto_perfil']['tmp_name']);

        if ($imatge === false) {
            $_SESSION['missatge_perfil'] = "El fitxer seleccionat no és una imatge vàlida.";
            header("Location: ../Html_Si/Perfil.php");
            exit;
        }

        $tipus = $imatge['mime'];

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($extensions[$tipus])) {
            $_SESSION['missatge_perfil'] = "Només s'admeten imatges JPG, PNG o WEBP.";
            header("Location: ../Html_Si/Perfil.php");
            exit;
        }

        // Crear el nom i la ruta de la fotografia
        $nomFoto = 'perfil_' . $id . '_' . bin2hex(random_bytes(8)) . '.' . $extensions[$tipus];

        $carpeta = __DIR__ . '/../Uploads/Perfils/';
        $rutaFoto = $carpeta . $nomFoto;

        // Guardar la fotografia
        if (!move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $rutaFoto)) {
            $_SESSION['missatge_perfil'] = "No s'ha pogut guardar la fotografia.";
            header("Location: ../Html_Si/Perfil.php");
            exit;
        }

        // Guardar la ruta a la base de dades
        $rutaBaseDades = '../Uploads/Perfils/' . $nomFoto;

        if (!$model->actualitzarFotoPerfil($id, $rutaBaseDades)) {
            unlink($rutaFoto);
            $_SESSION['missatge_perfil'] = "No s'ha pogut actualitzar la fotografia.";
            header("Location: ../Html_Si/Perfil.php");
            exit;
        }
    }

    $_SESSION['missatge_perfil'] = "El perfil s'ha actualitzat correctament.";

    header("Location: ../Html_Si/Perfil.php");
    exit;
}

// Obtenir les dades de l'usuari autenticat
$usuari = $model->obtenirPerfil($_SESSION['user_id']);

if (!$usuari) {
    header("Location: ../Html_Si/Principal_Registrat.php");
    exit;
}

?>
