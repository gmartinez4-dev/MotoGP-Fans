
<?php

/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: Perfil.php
 * Descripció: Mostra les dades del perfil de l'usuari
 * i permet modificar-les.
 */

// Recuperar la sessió automàticament
require_once __DIR__ . '/../Config/RecordarSessio.php';

// Comprovar que l'usuari ha iniciat sessió
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Html_No/Login.php");
    exit;
}

// Incloure el controlador del perfil
require_once __DIR__ . '/../Controlador/PerfilController.php';

// Recuperar el missatge del perfil
$missatgePerfil = $_SESSION['missatge_perfil'] ?? '';
unset($_SESSION['missatge_perfil']);
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Perfil personal de MotoGP Fans">
    <title>MotoGP | El meu perfil</title>
    <link rel="stylesheet" href="../Css/Styles.css">
</head>

<body>

    <?php if ($missatgePerfil !== ''): ?>
        <script>
            alert(<?= json_encode($missatgePerfil) ?>);
        </script>
    <?php endif; ?>

    <a href="#contenido" class="saltar-contenido">
        Salta al contingut principal
    </a>

    <header class="capçelera">

        <img class="logo" src="../Img/Logotipo-MotoGP-de-velocidad-y-color.webp"
            alt="Logotip de MotoGP Fans">

        <nav class="menu" aria-label="Navegació principal">
            <a href="./Principal_Registrat.php">Inici</a>
            <a href="./Fans-Zone.html">Zona de fans</a>
            <a href="./Historial.html">Historial de campions</a>
            <a href="./Circuits.html">Circuits</a>
            <a href="../Controlador/PilotController.php">Pilots</a>
        </nav>

        <div class="acces">
            <span>
                Benvingut/da, <?= htmlspecialchars($_SESSION['usuari'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <a class="signup" href="../Controlador/LogoutController.php">
                Tancar sessió
            </a>
        </div>

    </header>

    <main id="contenido" class="contenido-principal" tabindex="-1">

        <section class="panell-perfil">

            <div class="perfil-capcalera">
                <span class="perfil-etiqueta">EL MEU COMPTE</span>
                <h1>El meu perfil</h1>
                <p>Aquí pots consultar i modificar les teves dades personals.</p>
            </div>

            <div class="perfil-contingut">

                <form action="../Controlador/PerfilController.php" method="POST" enctype="multipart/form-data">

                    <div class="perfil-fotografia">
                        <h2>Fotografia de perfil</h2>

                        <?php if (!empty($usuari['foto_perfil'])): ?>
                            <img
                                src="<?= htmlspecialchars($usuari['foto_perfil'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="Fotografia de perfil"
                                width="150"
                                height="150"
                                style="object-fit: cover; border-radius: 50%;"
                            >
                        <?php else: ?>
                            <img
                                src="../Img/moto_default.webp"
                                alt="Motocicleta de competició de MotoGP"
                                width="150"
                                height="150"
                                style="object-fit: cover; border-radius: 50%;"
                            >
                        <?php endif; ?>

                        <label for="foto_perfil">Canviar fotografia</label>
                        <input
                            type="file"
                            id="foto_perfil"
                            name="foto_perfil"
                            accept="image/jpeg,image/png,image/webp"
                        >
                    </div>

                    <div class="perfil-dades">
                        <h2>Les meves dades</h2>

                        <label for="usuari">Nom d'usuari</label>
                        <input
                            type="text"
                            id="usuari"
                            name="usuari"
                            value="<?= htmlspecialchars($usuari['usuari'], ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <label for="correu">Correu electrònic</label>
                        <input
                            type="email"
                            id="correu"
                            name="correu"
                            value="<?= htmlspecialchars($usuari['correu'], ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <label for="data_naixement">Data de naixement</label>
                        <input
                            type="date"
                            id="data_naixement"
                            name="data_naixement"
                            value="<?= htmlspecialchars($usuari['data_naixement'], ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                        <button type="submit" name="actualitzar">
                            Guardar canvis
                        </button>
                    </div>

                </form>

            </div>

        </section>

    </main>

    <footer class="peu-pagina">
        <div class="peu-contingut">
            <h2>MotoGP Fans</h2>
            <nav aria-label="Enllaços del peu de pàgina">
                <a href="./Principal_Registrat.php">Inici</a>
                <a href="./Noticias.html">Notícies</a>
                <a href="./Equips.html">Equips</a>
                <a href="../Controlador/PilotController.php">Pilots</a>
            </nav>
        </div>

        <p class="copyright">
            © 2026 MotoGP Fans - Tots els drets reservats
        </p>
    </footer>

</body>
</html>
