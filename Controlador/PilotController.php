
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: PilotController.php
 * Descripció: Gestiona les operacions relacionades amb els pilots,
 * les cerques, l'ordenació i la seva administració.
 */


// Comprovar i recuperar la sessió automàticament
require_once __DIR__ . '/../Config/RecordarSessio.php';

// Carregar el model de pilots
require_once __DIR__ . '/../Model/PilotModel.php';

$model = new PilotModel($connexio);

$usuariAutenticat = isset($_SESSION['user_id']);
$usuariId = $usuariAutenticat ? (int) $_SESSION['user_id'] : null;
// Comprovar si l'usuari és administrador
$esAdmin = false;

if ($usuariAutenticat) {
    require_once __DIR__ . '/../Model/UserModel.php';

    $modelUsuari = new UserModel($connexio);
    $dadesUsuari = $modelUsuari->obtenirPerfil($usuariId);

    $esAdmin = $dadesUsuari && $dadesUsuari['rol'] === 'admin';
}

// Obtenir les cerques guardades de l'usuari
$cerquesGuardades = [];

if ($usuariAutenticat) {
    $cerquesGuardades = $modelUsuari->obtenirCerquesGuardades($usuariId);
}


// Obtenir els usuaris disponibles per reassignar pilots
$usuarisDisponibles = [];

if ($esAdmin) {
    $usuarisDisponibles = $modelUsuari->obtenirTotsUsuaris();
}


// Obtenim l'accio
$accio = $_POST['accio'] ?? $_GET['accio'] ?? 'llistar';


// Variables del formulari
$errors = [];
$pilot = [
    'nom' => '',
    'cognoms' => '',
    'nacionalitat' => '',
    'numero' => '',
    'equip_id' => ''
];

// Obtenim els equips
$equips = $model->obtenirEquips();

// CREAR, EDITAR I ELIMINAR
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Només els usuaris autenticats poden modificar pilots
    if (!$usuariAutenticat) {
        header("Location: ../Html_No/Login.php");
        exit;
    }

    // REASSIGNAR PILOT (NOMÉS ADMINISTRADORS)
    if ($accio === 'reassignar') {

        if (!$esAdmin) {
            die("No tens permís per reassignar pilots.");
        }

        $id = (int) ($_POST['id'] ?? 0);
        $nouUsuariId = (int) ($_POST['nou_usuari_id'] ?? 0);

        // Comprovar que el nou propietari existeix
        $idsUsuaris = array_column($usuarisDisponibles, 'id');

        if (!in_array($nouUsuariId, $idsUsuaris)) {
            die("L'usuari seleccionat no és vàlid.");
        }

        $model->reassignarPropietari($id, $nouUsuariId, $usuariId);

        header("Location: PilotController.php");
        exit;
    }

        // GUARDAR CERCA
        if ($accio === 'guardar_cerca') {

            $terme = trim($_POST['terme'] ?? '');

            if ($terme !== '' && strlen($terme) <= 255) {

                try {
                    $guardada = $modelUsuari->guardarCerca($usuariId, $terme);

                    if (!$guardada) {
                        die("Error: no s'ha pogut guardar la cerca.");
                    }

                } catch (PDOException $e) {
                    die("Error en guardar la cerca: " . $e->getMessage());
                }

            }

            header("Location: ../Controlador/PilotController.php?cerca=" . urlencode($terme));
            exit;
        }

    // ELIMINAR CERCA GUARDADA
    if ($accio === 'eliminar_cerca') {

        $idCerca = (int) ($_POST['id_cerca'] ?? 0);

        if ($idCerca > 0) {
            $modelUsuari->eliminarCercaGuardada($idCerca, $usuariId);
        }

        header("Location: ../Controlador/PilotController.php");
        exit;
    }

    // ELIMINAR PILOT
    if ($accio === 'eliminar') {

        $id = (int) ($_POST['id'] ?? 0);

        $model->eliminarPropi($id, $usuariId, $esAdmin);

        header("Location: PilotController.php");
        exit;
    }

    // RECOLLIR DADES DEL FORMULARI
    $pilot['nom'] = trim($_POST['nom'] ?? '');
    $pilot['cognoms'] = trim($_POST['cognoms'] ?? '');
    $pilot['nacionalitat'] = trim($_POST['nacionalitat'] ?? '');
    $pilot['numero'] = $_POST['numero'] ?? '';
    $pilot['equip_id'] = $_POST['equip_id'] ?? '';

    $numero = filter_var($pilot['numero'], FILTER_VALIDATE_INT);
    $equipId = filter_var($pilot['equip_id'], FILTER_VALIDATE_INT);

    // VALIDACIONS
    if ($pilot['nom'] === '') {
        $errors[] = "El nom és obligatori.";
    }

    if ($pilot['cognoms'] === '') {
        $errors[] = "Els cognoms són obligatoris.";
    }

    if ($pilot['nacionalitat'] === '') {
        $errors[] = "La nacionalitat és obligatòria.";
    }

    if ($numero === false || $numero < 0 || $numero > 999) {
        $errors[] = "El número ha de ser entre 0 i 999.";
    }

    $equipValid = false;

    foreach ($equips as $equip) {
        if ($equipId !== false && (int) $equip['id'] === $equipId) {
            $equipValid = true;
            break;
        }
    }

    if (!$equipValid) {
        $errors[] = "Has de seleccionar un equip vàlid.";
    }

    // CREAR PILOT
    if ($accio === 'crear') {

        if (empty($errors)) {

            $model->crear(
                $pilot['nom'],
                $pilot['cognoms'],
                $pilot['nacionalitat'],
                $numero,
                $equipId,
                $usuariId
            );

            header("Location: PilotController.php");
            exit;
        }
    }

    // EDITAR PILOT
    if ($accio === 'editar') {

        $id = (int) ($_POST['id'] ?? 0);

        $pilotActual = $model->obtenirPerId($id);

        if (!$pilotActual || (!$esAdmin && (int) $pilotActual['user_id'] !== $usuariId)) {
            die("No tens permís per editar aquest pilot.");
        }

        if (empty($errors)) {

            $model->editarPropi(
                $id,
                $pilot['nom'],
                $pilot['cognoms'],
                $pilot['nacionalitat'],
                $numero,
                $equipId,
                $usuariId,
                $esAdmin

            );

            header("Location: PilotController.php");
            exit;
        }
    }
}

// MOSTRAR FORMULARI DE CREACIO
if ($accio === 'crear') {

    if (!$usuariAutenticat) {
        header("Location: ../Html_No/Login.php");
        exit;
    }
}

// MOSTRAR FORMULARI D'EDICIO
if ($accio === 'editar') {

    if (!$usuariAutenticat) {
        header("Location: ../Html_No/Login.php");
        exit;
    }

    $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

    $pilotActual = $model->obtenirPerId($id);

    if (!$pilotActual || (!$esAdmin && (int) $pilotActual['user_id'] !== $usuariId)) {
        die("No tens permís per editar aquest pilot.");
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $pilot = $pilotActual;
    }
}

// PAGINACIO I CERCA
$cerca = trim($_GET['cerca'] ?? '');

$pilotsPerPagina = isset($_GET['quantitat']) ? (int) $_GET['quantitat'] : 5;

// Quantitats permeses
$quantitatsPermeses = [5, 10, 15, 20];

if (!in_array($pilotsPerPagina, $quantitatsPermeses, true)) {
    $pilotsPerPagina = 5;
}

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

if ($pagina < 1) {
    $pagina = 1;
}

$totalPilots = $model->obtenirTotalPilots($cerca);

$totalPagines = max(1, ceil($totalPilots / $pilotsPerPagina));

if ($pagina > $totalPagines) {
    $pagina = $totalPagines;
}

$offset = ($pagina - 1) * $pilotsPerPagina;

// ORDENACIO
$ordre = $_GET['ordre'] ?? 'numero';
$direccio = $_GET['direccio'] ?? 'ASC';

$campsPermesos = ['numero', 'nom', 'nacionalitat', 'equip'];

if (!in_array($ordre, $campsPermesos, true)) {
    $ordre = 'numero';
}

if (!in_array($direccio, ['ASC', 'DESC'], true)) {
    $direccio = 'ASC';
}

// Obtenir els pilots de la pagina actual
$pilots = $model->obtenirPilotsOrdenats(
    $pilotsPerPagina,
    $offset,
    $ordre,
    $direccio,
    $cerca
);

// Carreguem la vista
require_once __DIR__ . '/../Html_Si/Pilots.php';

?>
