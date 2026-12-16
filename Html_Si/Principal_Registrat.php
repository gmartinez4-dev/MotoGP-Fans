
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: Principal_Registrat.php
 * Descripció: Mostra la pàgina principal dels usuaris registrats.
 */

// Comprovar i recuperar la sessió automàticament
require_once __DIR__ . '/../Config/RecordarSessio.php';

// Si no hi ha cap usuari autenticat, anar al login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Html_No/Login.php");
    exit;
}
// Incloure la connexió i el model d'usuaris
require_once __DIR__ . '/../Config/conexio.php';
require_once __DIR__ . '/../Model/UserModel.php';

// Obtenir les dades de l'usuari actual
$modelUsuari = new UserModel($connexio);
$usuari = $modelUsuari->obtenirPerfil($_SESSION['user_id']);

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Zona de fans de MotoGP">
    <title>MotoGP | Fans</title>
    <link rel="stylesheet" href="../Css/Styles.css">

    <style>
        @media (forced-colors: active) {

            button,
            a,
            input {
                forced-color-adjust: auto;
                border: 1px solid ButtonText;
            }

            a:focus-visible,
            button:focus-visible,
            input:focus-visible {
                outline: 3px solid Highlight;
                outline-offset: 4px;
            }

            input {
                color: FieldText;
                background-color: Field;
            }
        }
    </style>
</head>

<body>

    <a href="#contenido" class="saltar-contenido">
        Salta al contingut principal
    </a>

    <header class="capçelera">

        <img class="logo" src="../Img/Logotipo-MotoGP-de-velocidad-y-color.webp" alt="Logotip de MotoGP Fans">

        <nav class="menu" aria-label="Navegació principal">
            <a href="./Principal_Registrat.php">Inici</a>
            <a href="./Fans-Zone.html">Zona de fans</a>
            <a href="./Historial.html">Historial de campions</a>
            <a href="./Circuits.html">Circuits</a>
            <a href="../Controlador/PilotController.php">Pilots</a>
        </nav>

        <div class="acces">
        <?php if (isset($usuari['rol']) && $usuari['rol'] === 'admin'): ?>
            <a class="signup" href="./Administracio.php">
                Administració
            </a>
        <?php else: ?>
            <span>
                Benvingut/da, <?= htmlspecialchars($_SESSION['usuari'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        <?php endif; ?>
            <a class="signup" href="./Perfil.php">
              El meu perfil
            </a>

            <a class="signup" href="../Controlador/LogoutController.php">
                Tancar sessió
            </a>
        </div>

    </header>

    <main id="contenido" class="contenido-principal" tabindex="-1">

        <section class="banner">

            <img src="../Img/Adelantamiento-MotoGP-a-toda-velocidad.webp"
                alt="Dos pilots de MotoGP competint en un avançament">

            <div class="banner-contenido">

                <h1 class="banner-titulo">
                    <span>Benvingut/da a la zona de fans de MotoGP</span>
                </h1>

                <a href="./Clasificació_carrera.html" class="banner-boton">
                    Descobreix la classificació del mundial de MotoGP
                </a>

            </div>

        </section>

        <nav class="menu-secundari" aria-label="Seccions destacades">
        
            <a href="./Calendari.html">
                <div>
                    <h2>Calendari</h2>
                    <p>Consulta el calendari de curses</p>
                </div>
            </a>

            <a href="./Equips.html">
                <div>
                    <h2>Equips</h2>
                    <p>Consulta la informació dels equips de MotoGP</p>
                </div>
            </a>

            <a href="./Clasificació_carrera.html">
                <div>
                    <h2>Classificació de l'últim Gran Premi</h2>
                    <p>Consulta la classificació de l'últim Gran Premi</p>
                </div>
            </a>

            <a href="./Noticias.html">
                <div>
                    <h2>Notícies</h2>
                    <p>Descobreix les últimes notícies del món de MotoGP</p>
                </div>
            </a>

        </nav>

        <section class="proxima-carrera" aria-labelledby="titol-carrera">

            <h2 id="titol-carrera" class="proxima-carrera-titulo">
                Pròxima cursa
            </h2>

            <div class="targeta-carrera">

                <div class="foto-circuit">
                    <img src="../Img/Australian-Motorcycle-Grand-Prix.webp"
                        alt="Vista del circuit del Gran Premi d'Austràlia">
                </div>

                <div class="info-circuit">

                    <h3 class="nom-circuit" lang="en">
                        Australian Motorcycle Grand Prix
                    </h3>

                    <p class="dades-circuit">
                        25 d'octubre de 2026, 27 voltes, 4,448 km i 12 revolts
                    </p>

                </div>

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
